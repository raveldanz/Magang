<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Enums\AnnouncementAudience;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\AnnouncementRequest;
use App\Models\Announcement;
use App\Services\Settings\AnnouncementManager;
use App\Services\Settings\SettingsPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function __construct(
        private readonly AnnouncementManager $manager,
        private readonly SettingsPage $settings,
    ) {}

    public function index(): View
    {
        $announcements = $this->manager->available() ? Announcement::latest('id')->paginate(15) : null;

        return view('admin.system-settings.announcements.index', [
            'announcements' => $announcements,
            'nav' => $this->settings->navigation(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Announcement(['audience' => AnnouncementAudience::EVERYONE]));
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        abort_unless($this->manager->available(), 503);
        $this->manager->save($request->validated());

        return redirect()->route('admin.system_settings.announcements.index')->with('success', 'Pengumuman disimpan.');
    }

    public function edit(int $announcement): View
    {
        abort_unless($this->manager->available(), 503);

        return $this->form(Announcement::findOrFail($announcement));
    }

    public function update(AnnouncementRequest $request, int $announcement): RedirectResponse
    {
        abort_unless($this->manager->available(), 503);
        $this->manager->save($request->validated(), $announcement);

        return redirect()->route('admin.system_settings.announcements.index')->with('success', 'Pengumuman diperbarui.');
    }

    private function form(Announcement $announcement): View
    {
        abort_unless($this->manager->available(), 503);

        return view('admin.system-settings.announcements.form', [
            'announcement' => $announcement,
            'audiences' => AnnouncementAudience::cases(),
            'nav' => $this->settings->navigation(),
        ]);
    }
}
