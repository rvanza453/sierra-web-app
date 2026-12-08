<?php

namespace App\Modules\DataTransfer\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\DataTransfer\Requests\ImportCsvRequest;
use App\Modules\DataTransfer\Services\DataTransferService;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataTransferController extends Controller
{
    public function __construct(
        private readonly DataTransferService $dataTransferService
    ) {}

    public function template(string $entity): StreamedResponse
    {
        Gate::authorize('manage', User::class);
        $rows = $this->dataTransferService->templateRows($entity);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, "template-{$entity}.csv", ['Content-Type' => 'text/csv']);
    }

    public function export(string $entity): StreamedResponse
    {
        Gate::authorize('manage', User::class);
        $rows = $this->dataTransferService->exportRows($entity);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, array_map([$this, 'sanitizeCsvCell'], $row));
            }
            fclose($out);
        }, "{$entity}.csv", ['Content-Type' => 'text/csv']);
    }

    public function import(ImportCsvRequest $request, string $entity): RedirectResponse
    {
        Gate::authorize('manage', User::class);
        $stats = $this->dataTransferService->importCsv($entity, $request->file('file'));

        return back()->with(
            'success',
            "Berhasil mengimpor {$stats['imported']} baris baru. Dilewati: {$stats['skipped_existing']} sudah ada, {$stats['skipped_invalid']} tidak valid."
        );
    }

    private function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }
}
