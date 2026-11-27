<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveEventPromoRequest;
use App\Http\Requests\Admin\SavePromoRequest;
use App\Models\Category;
use App\Models\EventPromo;
use App\Models\Product;
use App\Models\Promo;
use App\Services\Admin\CatalogManager;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PromoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/promos/Index', [
            'promos' => Promo::query()->latest()->get(),
            'eventPromos' => EventPromo::query()->latest()->get()->map(fn (EventPromo $event) => [...$event->toArray(), 'status_label' => $event->statusLabel()]),
            'activeWinningEventId' => EventPromo::activeEvent()?->id,
        ]);
    }

    public function create(): Response
    {
        return $this->form();
    }

    public function edit(Promo $promo): Response
    {
        return $this->form($promo);
    }

    public function store(SavePromoRequest $request, CatalogManager $catalog): RedirectResponse
    {
        $catalog->savePromo(null, $request->validated());

        return $this->saved();
    }

    public function update(SavePromoRequest $request, Promo $promo, CatalogManager $catalog): RedirectResponse
    {
        $catalog->savePromo($promo, $request->validated());

        return $this->saved();
    }

    public function toggle(Promo $promo): RedirectResponse
    {
        $promo->update(['is_active' => ! $promo->is_active]);

        return $this->saved();
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $promo->delete();

        return $this->saved();
    }

    public function createEvent(): Response
    {
        return $this->eventForm();
    }

    public function editEvent(EventPromo $eventPromo): Response
    {
        return $this->eventForm($eventPromo);
    }

    public function storeEvent(SaveEventPromoRequest $request, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveEvent(null, $request->validated());

        return $this->saved();
    }

    public function updateEvent(SaveEventPromoRequest $request, EventPromo $eventPromo, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveEvent($eventPromo, $request->validated());

        return $this->saved();
    }

    public function toggleEvent(EventPromo $eventPromo): RedirectResponse
    {
        $eventPromo->update(['is_active' => ! $eventPromo->is_active]);

        return $this->saved();
    }

    public function duplicateEvent(EventPromo $eventPromo): RedirectResponse
    {
        $copy = $eventPromo->replicate();
        $copy->fill(['name' => $eventPromo->name.' (Salinan)', 'is_active' => false, 'popup_version' => 1]);
        $copy->save();

        return redirect()->route('admin.promos.events.edit', $copy)->with('success', 'Salinan dibuat dalam keadaan nonaktif. Sesuaikan jadwal sebelum mengaktifkan.');
    }

    public function destroyEvent(EventPromo $eventPromo): RedirectResponse
    {
        $eventPromo->delete();

        return $this->saved();
    }

    private function form(?Promo $promo = null): Response
    {
        return Inertia::render('admin/promos/Form', [
            'promo' => $promo,
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function eventForm(?EventPromo $event = null): Response
    {
        return Inertia::render('admin/promos/EventForm', [
            'eventPromo' => $event,
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
            'weekdays' => EventPromo::WEEKDAYS,
        ]);
    }

    private function saved(): RedirectResponse
    {
        return redirect()->route('admin.promos.index')->with('success', 'Perubahan promo disimpan.');
    }
}
