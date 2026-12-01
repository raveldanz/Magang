<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\SignatoryRequest;
use App\Models\Signatory;
use App\Services\Documents\SignatoryManager;
use App\Services\Documents\SignatureImageStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SignatoryController extends Controller
{
    public function __construct(
        private readonly SignatoryManager $manager,
        private readonly SignatureImageStore $images,
    ) {}

    public function store(SignatoryRequest $request): RedirectResponse
    {
        $this->manager->create(
            $request->safe()->except(['signature', 'stamp']),
            $request->user(),
            $request->file('signature'),
            $request->file('stamp'),
        );

        return $this->back('Pejabat ditambahkan.');
    }

    public function update(SignatoryRequest $request, Signatory $signatory): RedirectResponse
    {
        $this->manager->update(
            $signatory,
            $request->safe()->except(['signature', 'stamp']),
            $request->user(),
            $request->file('signature'),
            $request->file('stamp'),
        );

        return $this->back('Pejabat diperbarui.');
    }

    public function destroy(Request $request, Signatory $signatory): RedirectResponse
    {
        $this->manager->delete($signatory, $request->user());

        return $this->back('Pejabat dihapus.');
    }

    public function image(Signatory $signatory, string $jenis): Response
    {
        abort_unless(in_array($jenis, SignatureImageStore::KINDS, true), 404);

        $path = $jenis === 'tanda-tangan' ? $signatory->signature_path : $signatory->stamp_path;
        $contents = $this->images->contents($path);
        abort_if($contents === null, 404);

        return response($contents, 200, [
            'Content-Type' => $this->images->mime($path),
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function back(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.system_settings.show', ['category' => 'dokumen', 'section' => 'pejabat'])
            ->with('success', $message);
    }
}
