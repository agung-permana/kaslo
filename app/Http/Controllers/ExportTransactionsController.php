<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportTransactionsController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $filename = 'kaslo-transaksi-'.now()->format('Y-m-d').'.csv';
        $user = $request->user();

        return response()->streamDownload(function () use ($user): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Tipe', 'Nominal', 'Dompet', 'Dompet Tujuan', 'Kategori', 'Catatan']);

            $user->transactions()
                ->with(['wallet', 'toWallet', 'category'])
                ->orderByDesc('transacted_at')
                ->chunk(200, function ($transactions) use ($handle): void {
                    foreach ($transactions as $tx) {
                        fputcsv($handle, [
                            $tx->transacted_at->format('Y-m-d H:i:s'),
                            $tx->type,
                            $tx->amount,
                            $tx->wallet?->name ?? '',
                            $tx->toWallet?->name ?? '',
                            $tx->category?->name ?? '',
                            $tx->note ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
