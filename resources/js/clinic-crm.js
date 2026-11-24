import { mountCrmLeads } from './crm-leads';
import { mountClinicOperations } from './clinic-operations';
import { mountClinicCalendar } from './clinic-calendar';
import { mountClinicProfile } from './clinic-profile';
import { mountClinicTreatmentPrices } from './clinic-treatment-prices';
import { mountClinicBranchManagement } from './clinic-branch-management';
import { mountClinicSocialLinks } from './clinic-social-links';
import { mountClinicLedger } from './clinic-ledger';
import { mountClinicManagement } from './clinic-management';
import { mountClinicInventory } from './clinic-inventory';

const metricNumber = new Intl.NumberFormat('tr-TR');
const metricLabels = {
    today_appointments: 'Bugünkü randevular',
    open_tasks: 'Açık görev',
    pending_follow_ups: 'Bekleyen takip',
    total_leads: 'Toplam hasta adayı',
    new_leads: 'Yeni hasta adayı',
    converted_leads: 'Başarılı aday',
    lost_leads: 'Sonuçsuz aday',
};

export function mountClinicCrm(section, api, { openConversation, ...appointmentDialogs }) {
    const find = (part) => section.querySelector('[data-crm-' + part + ']');
    const title = section.querySelector('#clinic-crm-name');
    const plan = find('plan');
    const branchField = find('branch-field');
    const branch = find('branch');
    const refresh = find('refresh');
    const status = find('status');
    const summary = find('summary');
    const metrics = find('metrics');
    const pipeline = find('pipeline');
    const stageEditor = find('stage-editor');
    const stageForm = find('stage-form');
    const stageFields = stageForm.querySelector('fieldset');
    const stageStatus = find('stage-status');
    const views = new Map(Array.from(section.querySelectorAll('[data-crm-view]'), (view) => [
        view.dataset.crmView, { panel: view, modules: Array.from(view.children) },
    ]));
    const viewLinks = section.querySelectorAll('[data-crm-view-link]');
    let requestedView = 'overview';
    let previousBusiness = null;

    function syncViews(openPanel = false) {
        const available = (name) => name === 'overview' || views.get(name).modules.some((node) => !node.hidden);
        const activeView = available(requestedView) ? requestedView : 'overview';
        for (const [name, { panel, modules }] of views) {
            const active = name === activeView;
            const changed = panel.hidden === active;
            panel.hidden = !active;
            if (active && (openPanel || changed)) {
                const primary = modules.find((node) => !node.hidden);
                if (primary instanceof HTMLDetailsElement) {
                    primary.open = true;
                }
            }
        }
        for (const link of viewLinks) {
            const name = link.dataset.crmViewLink;
            link.hidden = !available(name);
            if (name === activeView) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        }
    }

    function showView(name) {
        requestedView = name;
        syncViews(true);
    }

    // Panels already expose authorization and readiness through their own hidden state.
    const availability = new MutationObserver(() => syncViews());
    for (const { modules } of views.values()) {
        for (const node of modules) {
            availability.observe(node, { attributes: true, attributeFilter: ['hidden'] });
        }
    }
    for (const link of viewLinks) {
        link.addEventListener('click', () => {
            const name = link.dataset.crmViewLink;
            showView(name);
            const panel = views.get(name).panel;
            const heading = panel.querySelector('summary, h3');
            if (heading && heading.getClientRects().length) {
                heading.tabIndex = -1;
                heading.focus();
            }
        });
    }

    const operations = mountClinicOperations(find('operations'), api);
    const branchManagement = mountClinicBranchManagement(find('branch-management'), api, (saved) => {
        businessLoad = loadBusiness(saved.status === 'active' ? String(saved.id) : branch.value);
    });
    const treatmentPrices = mountClinicTreatmentPrices(find('prices'), api);
    const socialLinks = mountClinicSocialLinks(find('social-links'), api);
    const management = mountClinicManagement(find('management'), api, {
        async openAppointment(visit) {
            if (await selectRecordBranch(visit)) {
                showView('calendar');
                await calendar.openAppointment(visit, { showCard: true });
            }
        },
        openOverdue: (record) => openManagementPanel(record, 'finance', ledger.openOverdue),
        openLowStock: (record) => openManagementPanel(record, 'inventory', inventory.openLowStock),
    });
    const ledger = mountClinicLedger(find('ledger'), api, management.refresh);
    const inventory = mountClinicInventory(find('inventory'), api, management.refresh);
    const calendar = mountClinicCalendar(find('calendar'), api, {
        ...appointmentDialogs,
        openLead(id) {
            showView('leads');
            return leads.openLead(id);
        },
    });
    const leads = mountCrmLeads(find('leads'), {
        api, onChanged: refreshDashboard,
        openConversation: (item, leadId) => openConversation(item, {
            business_id: businessId, branch_id: branch.value, crm_lead_id: leadId,
        }),
        openAppointment(...args) {
            showView('calendar');
            return calendar.openAppointment(...args);
        },
        bookForPatient(...args) {
            showView('calendar');
            return calendar.bookForPatient(...args);
        },
    });
    const profile = mountClinicProfile(find('profile'), api, (saved) => {
        title.textContent = saved.clinic.name;
        branch.selectedOptions[0].textContent = saved.branch.name;
    });
    let businessId = null;
    let businessLoad;
    let branchLoad;
    let canManageOperations = false;
    let request = 0;
    let stageRequest = 0;

    function showStatus(text = '') {
        status.textContent = text;
        status.hidden = !text;
    }

    function clearSummary() {
        summary.hidden = true;
        metrics.replaceChildren();
        pipeline.replaceChildren();
    }

    function showStageStatus(text = '') {
        stageStatus.textContent = text;
        stageStatus.hidden = !text;
    }

    function resetStageEditor() {
        stageRequest++;
        stageEditor.open = false;
        stageForm.reset();
        stageFields.disabled = false;
        showStageStatus();
    }

    function setLoading(loading) {
        branch.disabled = loading;
        refresh.disabled = loading;
    }

    function setBranchPanels(id) {
        leads.setBranch(id);
        operations.setBranch(canManageOperations ? id : null);
        treatmentPrices.setBranch(id, businessId);
        socialLinks.setBranch(null);
        ledger.setBranch(null);
        inventory.setBranch(null);
        calendar.setBranch(id, canManageOperations);
        profile.setBranch(canManageOperations ? businessId : null, id);
    }

    async function loadDashboard(branchId, pending) {
        clearSummary();
        showStatus('CRM özeti yükleniyor…');
        const dashboard = await api('/branches/' + branchId + '/crm/dashboard');
        if (pending !== request) {
            return;
        }

        const catalogBranch = dashboard.can_manage_branch_catalog ? branchId : null;
        operations.setBranch(catalogBranch);
        socialLinks.setBranch(catalogBranch);
        ledger.setBranch(dashboard.can_view_finances ? branchId : null, businessId);
        inventory.setBranch(dashboard.can_view_inventory ? branchId : null);
        metrics.replaceChildren(...Object.entries(metricLabels).map(([key, label]) => {
            const metric = find('metric').content.firstElementChild.cloneNode(true);
            metric.querySelector('dt').textContent = label;
            metric.querySelector('dd').textContent = metricNumber.format(dashboard.summary[key]);
            return metric;
        }));

        const stages = dashboard.pipeline.filter((stage) => stage.is_active);
        pipeline.replaceChildren(...stages.map((stage) => {
            const row = find('stage').content.firstElementChild.cloneNode(true);
            row.querySelector('span').textContent = stage.name;
            row.querySelector('strong').textContent = stage.lead_count;
            return row;
        }));
        find('empty-pipeline').hidden = stages.length > 0;
        summary.hidden = false;
        showStatus();
    }

    async function loadBusiness(preferredBranch = '') {
        const pending = ++request;
        branchLoad = null;
        resetStageEditor();
        setBranchPanels(null);
        clearSummary();
        title.textContent = '';
        plan.hidden = true;
        branchField.hidden = true;
        branch.replaceChildren();
        setLoading(true);
        showStatus('Klinik CRM alanı yükleniyor…');
        let workspaceLoaded = false;

        try {
            const clinic = await api('/businesses/' + businessId + '/crm');
            if (pending !== request) {
                return;
            }

            workspaceLoaded = true;
            title.textContent = clinic.name;
            canManageOperations = clinic.can_manage_operations;
            plan.textContent = clinic.membership_plan ? 'Üyelik planı · ' + clinic.membership_plan + ' · Ücretsiz' : 'Üyelik planı seçilmedi.';
            plan.hidden = !canManageOperations;
            branchManagement.setBusiness(canManageOperations ? businessId : null);
            find('return').textContent = canManageOperations ? 'Başvurulara dön' : 'Çalışma alanına dön';
            const branches = clinic.branches;
            management.setBusiness(branches.length ? businessId : null);
            if (!branches.length) {
                showStatus('Bu klinikte aktif şube bulunmuyor.');
                return;
            }

            branch.replaceChildren(...branches.map((item) => new Option(item.name, item.id)));
            branch.value = branches.some((item) => String(item.id) === preferredBranch)
                ? preferredBranch
                : String(branches[0].id);
            branchField.hidden = false;
            setBranchPanels(branch.value);
            await loadDashboard(branch.value, pending);
        } catch (error) {
            if (pending === request) {
                if (!workspaceLoaded && [401, 403, 404].includes(error.status)) {
                    branchManagement.setBusiness(null);
                }
                showStatus(error.message);
            }
        } finally {
            if (pending === request) {
                setLoading(false);
            }
        }
    }

    async function refreshDashboard() {
        const pending = ++request;
        setLoading(true);
        try {
            await loadDashboard(branch.value, pending);
        } catch (error) {
            if (pending === request) {
                showStatus(error.message);
            }
        } finally {
            if (pending === request) {
                setLoading(false);
            }
        }
    }

    refresh.addEventListener('click', async () => {
        businessLoad = loadBusiness(branch.value);
        await businessLoad;
        branchManagement.refresh();
    });
    branch.addEventListener('change', () => {
        resetStageEditor();
        setBranchPanels(branch.value);
        branchLoad = refreshDashboard();
    });

    stageForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!branch.value || stageFields.disabled) {
            return;
        }

        const name = stageForm.elements.namedItem('name').value.trim();
        if (!name) {
            showStageStatus('Aşama adını girin.');
            return;
        }

        const pending = ++stageRequest;
        stageFields.disabled = true;
        showStageStatus('Aşama kaydediliyor…');
        try {
            await api('/branches/' + branch.value + '/crm/pipeline-stages', { name });
        } catch (error) {
            if (pending === stageRequest) {
                stageFields.disabled = false;
                showStageStatus(error.message);
            }
            return;
        }

        if (pending === stageRequest) {
            resetStageEditor();
            refreshDashboard();
        }
    });

    async function selectRecordBranch(record) {
        await businessLoad;
        const targetBranch = String(record.branch_id);
        if (String(record.business_id) !== businessId || !Array.from(branch.options).some((option) => option.value === targetBranch)) {
            return false;
        }
        if (branch.value !== targetBranch) {
            branch.value = targetBranch;
            branch.dispatchEvent(new Event('change'));
        }

        return true;
    }

    async function openManagementPanel(record, view, open) {
        if (!await selectRecordBranch(record)) {
            management.refresh();
            return;
        }
        const loading = branchLoad;
        await loading;
        if (loading !== branchLoad || String(record.business_id) !== businessId || String(record.branch_id) !== branch.value) {
            return;
        }
        if (open()) {
            showView(view);
        } else {
            showStatus('Bu şubedeki kaydı açma yetkinizi kontrol edin.');
            management.refresh();
        }
    }

    return {
        async openLead(record, options) {
            if (await selectRecordBranch(record)) {
                showView('leads');
                await leads.openLead(record.crm_lead_id, options);
            }
        },
        async openAppointment(appointment) {
            if (await selectRecordBranch(appointment)) {
                showView('calendar');
                await calendar.openAppointment(appointment, { showCard: true });
            }
        },
        setBusiness(id) {
            if (businessId === id) {
                return;
            }
            businessId = id;
            section.hidden = !id;
            branchManagement.setBusiness(null);
            management.setBusiness(null);

            if (id) {
                if (previousBusiness !== id) {
                    previousBusiness = id;
                    showView('overview');
                }
                businessLoad = loadBusiness();
            } else {
                request++;
                resetStageEditor();
                setBranchPanels(null);
                clearSummary();
                title.textContent = '';
                branch.replaceChildren();
                branchField.hidden = true;
                showStatus();
            }
        },
    };
}
