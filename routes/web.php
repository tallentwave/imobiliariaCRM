<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\CommissionController as AdminCommissionController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DealController as AdminDealController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\FeatureController as AdminFeatureController;
use App\Http\Controllers\Admin\InspectionController as AdminInspectionController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\LeaseController as AdminLeaseController;
use App\Http\Controllers\Admin\ListingAgreementController as AdminListingAgreementController;
use App\Http\Controllers\Admin\MaintenanceRequestController as AdminMaintenanceRequestController;
use App\Http\Controllers\Admin\OpportunityController as AdminOpportunityController;
use App\Http\Controllers\Admin\PrivacyRequestController as AdminPrivacyRequestController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\PropertyDossierController as AdminPropertyDossierController;
use App\Http\Controllers\Admin\PortalInviteController as AdminPortalInviteController;
use App\Http\Controllers\Admin\PropertyImageController as AdminPropertyImageController;
use App\Http\Controllers\Admin\ProposalController as AdminProposalController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TenantScreeningController as AdminTenantScreeningController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VisitController as AdminVisitController;
use App\Http\Controllers\ClientAreaController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OwnerPortalController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TenantPortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SavedSearchController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site público
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/imoveis', [PropertyController::class, 'index'])->name('imoveis.index');
Route::get('/imoveis/{property}', [PropertyController::class, 'show'])->name('imoveis.show');
Route::get('/sobre', [PageController::class, 'about'])->name('sobre');
Route::get('/contato', [PageController::class, 'contact'])->name('contato');
Route::post('/contato', [LeadController::class, 'store'])->name('leads.store');
Route::post('/imoveis/{property}/agendar-visita', [LeadController::class, 'scheduleVisit'])->name('visits.schedule');

/*
|--------------------------------------------------------------------------
| Área do cliente (autenticado)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return match (true) {
            $user->isStaff() => redirect()->route('admin.dashboard'),
            $user->hasRole('proprietario') => redirect()->route('proprietario.dashboard'),
            $user->hasRole('inquilino') => redirect()->route('inquilino.dashboard'),
            default => redirect()->route('minha-conta'),
        };
    })->name('dashboard');

    Route::get('/minha-conta', [ClientAreaController::class, 'index'])->name('minha-conta');
    Route::post('/favoritos/{property}', [FavoriteController::class, 'toggle'])->name('favoritos.toggle');
    Route::post('/buscas-salvas', [SavedSearchController::class, 'store'])->name('buscas-salvas.store');
    Route::delete('/buscas-salvas/{savedSearch}', [SavedSearchController::class, 'destroy'])->name('buscas-salvas.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Portal do proprietário
    Route::middleware('role:proprietario')->prefix('proprietario')->name('proprietario.')->group(function () {
        Route::get('/', [OwnerPortalController::class, 'index'])->name('dashboard');
        Route::post('vistorias/{inspection}/aceitar', [OwnerPortalController::class, 'acceptInspection'])->name('inspections.accept');
        Route::post('analises/{screening}/decidir', [OwnerPortalController::class, 'decideScreening'])->name('screenings.decide');
        Route::post('manutencao/{maintenanceRequest}/aprovar', [OwnerPortalController::class, 'approveMaintenance'])->name('maintenance.approve');
        Route::get('extrato/{month}', [OwnerPortalController::class, 'statement'])->name('statement');
        Route::get('informe-anual/{year}', [OwnerPortalController::class, 'annualReport'])->name('annual-report');
    });

    // Portal do inquilino
    Route::middleware('role:inquilino')->prefix('inquilino')->name('inquilino.')->group(function () {
        Route::get('/', [TenantPortalController::class, 'index'])->name('dashboard');
        Route::get('contrato/{lease}', [TenantPortalController::class, 'contractPdf'])->name('contract-pdf');
        Route::post('vistorias/{inspection}/aceitar', [TenantPortalController::class, 'acceptInspection'])->name('inspections.accept');
        Route::post('manutencao', [TenantPortalController::class, 'storeMaintenance'])->name('maintenance.store');
    });
});

/*
|--------------------------------------------------------------------------
| Painel administrativo / CRM (ALTIUS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin|corretor|financeiro|captador|compliance'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Contatos (registo mestre de pessoas/empresas)
        Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::get('contacts/{contact}/edit', [AdminContactController::class, 'edit'])->name('contacts.edit');
        Route::put('contacts/{contact}', [AdminContactController::class, 'update'])->name('contacts.update');
        Route::post('contacts/{contact}/convidar-portal', [AdminPortalInviteController::class, 'store'])->name('contacts.invite-portal');

        // Imóveis
        Route::resource('properties', AdminPropertyController::class)->except(['show']);
        Route::get('properties/{property}/matches', [AdminPropertyController::class, 'matches'])->name('properties.matches');
        Route::get('geocode', [AdminPropertyController::class, 'geocode'])->name('geocode');
        Route::delete('property-images/{image}', [AdminPropertyImageController::class, 'destroy'])->name('property-images.destroy');

        // Dossiê de Segurança (selo "Imóvel Verificado")
        Route::get('properties/{property}/dossie', [AdminPropertyDossierController::class, 'show'])->name('properties.dossier.show');
        Route::post('properties/{property}/dossie/approve', [AdminPropertyDossierController::class, 'approve'])->name('properties.dossier.approve');
        Route::post('properties/{property}/dossie/reject', [AdminPropertyDossierController::class, 'reject'])->name('properties.dossier.reject');
        Route::patch('dossier-items/{item}', [AdminPropertyDossierController::class, 'updateItem'])->name('dossier-items.update');
        Route::post('dossier-items/{item}/documents', [AdminPropertyDossierController::class, 'storeDocument'])->name('dossier-items.documents.store');
        Route::post('property-images/{image}/cover', [AdminPropertyImageController::class, 'setCover'])->name('property-images.cover');

        // Captação (listing agreements)
        Route::resource('listings', AdminListingAgreementController::class)->except(['show']);

        // Leads
        Route::resource('leads', AdminLeadController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('leads/{lead}/convert', [AdminLeadController::class, 'convertToOpportunity'])->name('leads.convert');
        Route::post('leads/{lead}/documents', [AdminDocumentController::class, 'storeForLead'])->name('leads.documents.store');
        Route::get('documents/{document}/download', [AdminDocumentController::class, 'download'])->name('documents.download');
        Route::delete('documents/{document}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');

        // Oportunidades e propostas
        Route::get('opportunities', [AdminOpportunityController::class, 'index'])->name('opportunities.index');
        Route::get('opportunities/{opportunity}', [AdminOpportunityController::class, 'show'])->name('opportunities.show');
        Route::put('opportunities/{opportunity}', [AdminOpportunityController::class, 'update'])->name('opportunities.update');
        Route::post('opportunities/{opportunity}/requirements', [AdminOpportunityController::class, 'storeRequirement'])->name('opportunities.requirements.store');
        Route::delete('opportunities/{opportunity}/requirements/{requirement}', [AdminOpportunityController::class, 'destroyRequirement'])->name('opportunities.requirements.destroy');

        Route::post('opportunities/{opportunity}/proposals', [AdminProposalController::class, 'store'])->name('proposals.store');
        Route::post('proposals/{proposal}/counter', [AdminProposalController::class, 'counter'])->name('proposals.counter');
        Route::post('proposals/{proposal}/accept', [AdminProposalController::class, 'accept'])->name('proposals.accept');
        Route::post('proposals/{proposal}/reject', [AdminProposalController::class, 'reject'])->name('proposals.reject');
        Route::post('proposals/{proposal}/deal', [AdminDealController::class, 'createFromProposal'])->name('proposals.create-deal');

        // Negócios / Deal Room
        Route::get('deals', [AdminDealController::class, 'index'])->name('deals.index');
        Route::get('deals/{deal}', [AdminDealController::class, 'show'])->name('deals.show');
        Route::patch('deals/{deal}/status', [AdminDealController::class, 'updateStatus'])->name('deals.update-status');
        Route::post('deal-checklists/{checklist}/toggle', [AdminDealController::class, 'toggleChecklist'])->name('deal-checklists.toggle');

        // Visitas
        Route::resource('visits', AdminVisitController::class)->except(['show']);

        // Locações (núcleo da administração de aluguéis)
        Route::get('locacoes', [AdminLeaseController::class, 'index'])->name('leases.index');
        Route::get('locacoes/{lease}', [AdminLeaseController::class, 'show'])->name('leases.show');
        Route::post('lease-charges/{charge}/pagar', [AdminLeaseController::class, 'markChargePaid'])->name('lease-charges.mark-paid');
        Route::post('owner-payouts/{payout}/pagar', [AdminLeaseController::class, 'markPayoutPaid'])->name('owner-payouts.mark-paid');

        // Vistorias
        Route::post('locacoes/{lease}/vistorias', [AdminInspectionController::class, 'store'])->name('inspections.store');
        Route::post('vistorias/{inspection}/realizar', [AdminInspectionController::class, 'perform'])->name('inspections.perform');
        Route::post('vistorias/{inspection}/itens', [AdminInspectionController::class, 'storeItem'])->name('inspections.items.store');
        Route::delete('vistoria-itens/{item}', [AdminInspectionController::class, 'destroyItem'])->name('inspection-items.destroy');

        // Manutenção
        Route::post('locacoes/{lease}/manutencao', [AdminMaintenanceRequestController::class, 'store'])->name('maintenance.store');
        Route::patch('manutencao/{maintenanceRequest}', [AdminMaintenanceRequestController::class, 'update'])->name('maintenance.update');

        // Análise de inquilino
        Route::post('deals/{deal}/analise-inquilino', [AdminTenantScreeningController::class, 'store'])->name('tenant-screenings.store');

        // Comissões
        Route::get('comissoes', [AdminCommissionController::class, 'index'])->name('commissions.index');
        Route::get('comissoes/export', [AdminCommissionController::class, 'export'])->name('commissions.export');
        Route::post('comissoes/{event}/aprovar', [AdminCommissionController::class, 'approve'])->name('commissions.approve');
        Route::post('comissoes/splits/{split}/pagar', [AdminCommissionController::class, 'markSplitPaid'])->name('commissions.mark-paid');

        // Exportação para portais
        Route::get('exportar', [AdminExportController::class, 'index'])->name('export.index');
        Route::get('exportar/zap-vivareal.xml', [AdminExportController::class, 'zapVivaReal'])->name('export.zap-vivareal');
        Route::get('exportar/olx.xml', [AdminExportController::class, 'olx'])->name('export.olx');

        // Auditoria e privacidade (LGPD)
        Route::get('auditoria', [AdminAuditLogController::class, 'index'])->name('audit.index');
        Route::get('privacidade', [AdminPrivacyRequestController::class, 'index'])->name('privacy.index');
        Route::patch('privacidade/{privacyRequest}', [AdminPrivacyRequestController::class, 'update'])->name('privacy.update');

        Route::get('features', [AdminFeatureController::class, 'index'])->name('features.index');
        Route::post('features', [AdminFeatureController::class, 'store'])->name('features.store');
        Route::delete('features/{feature}', [AdminFeatureController::class, 'destroy'])->name('features.destroy');

        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::patch('settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });

require __DIR__.'/auth.php';
