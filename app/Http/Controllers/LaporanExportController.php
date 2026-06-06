<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Response;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Image;

class LaporanExportController extends Controller
{
    private const CM = 567; // 1 cm = 567 twip

    public function rekapTahunan(int $year): Response
    {
        $setting = Setting::query()->first();

        $visits = Visit::query()->whereYear('created_at', $year)->get();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = $visits->filter(fn($v) => $v->created_at?->month === $m)->count();
        }
        $total = array_sum($months);

        $owner = $setting?->owner ?? '';
        $sipNumber = $setting?->sip_number ?? '';
        $address = $setting?->address ?? '';
        $telephone = $setting?->telephone ?? '';
        $business = $setting?->business ?? 'Praktek Keperawatan Mandiri';
        $icon = $setting?->icon ?? '';
        $exportDate = Carbon::now()->translatedFormat('d F Y');

        // ─── Setup dokumen ────────────────────────────────────────────────
        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => (int) (self::CM * 1),
            'marginRight' => (int) (self::CM * 1.5),
            'marginBottom' => (int) (self::CM * 1),
            'marginLeft' => (int) (self::CM * 1.5),
        ]);

        // ─── KOP SURAT ───────────────────────────────────────────────────
        if ($icon && file_exists(public_path($icon))) {
            $section->addImage(public_path($icon), [
                'width' => 80,
                'height' => 80,
                'wrappingStyle' => 'square',
                'positioning' => 'absolute',
                'posHorizontal' => Image::POSITION_HORIZONTAL_LEFT,
                'posHorizontalRel' => 'margin',
                'posVertical' => Image::POSITION_VERTICAL_TOP,
                'posVerticalRel' => 'line',
            ]);
        }

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText(mb_strtoupper($business), ['bold' => true, 'size' => 14]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText(mb_strtoupper($owner), ['bold' => true, 'underline' => Font::UNDERLINE_SINGLE, 'size' => 14]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText($sipNumber, ['size' => 12]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText($address, ['size' => 12]);

        $p = $section->addTextRun([
            'alignment' => Jc::CENTER,
            'spaceAfter' => 0,
            'spaceBefore' => 0,
            'borderBottomSize' => 12,
            'borderBottomColor' => '000000',
        ]);
        $p->addText(str_repeat(' ', 20) . 'NO. HP/WA: ' . $telephone . str_repeat(' ', 20), ['size' => 11]);

        // ─── JUDUL & META ─────────────────────────────────────────────────
        $section->addTextRun(['spaceAfter' => 0, 'spaceBefore' => 80])
            ->addText('Bukti Pelayanan Keprofesian', ['bold' => true, 'size' => 12]);

        $this->addLabelValue($section, 'Nama              ', ': ' . $owner);
        $this->addLabelValue($section, 'Nomor SIP     ', ': 503/206/SIIP/VII/2022');
        $this->addLabelValue($section, 'Rentang          ', ': 1 Tahun');
        $this->addLabelValue($section, 'Periode           ', ': Tahun ' . $year);

        $section->addText(' ', ['size' => 8], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        // ─── TABEL REKAP ──────────────────────────────────────────────────
        $totalW = 10206;
        $colWidths = [
            (int) (49.65 / 482.2 * $totalW),
            (int) (63.85 / 482.2 * $totalW),
            (int) (63.5 / 482.2 * $totalW),
            (int) (149.15 / 482.2 * $totalW),
            0,
        ];
        $colWidths[4] = $totalW - array_sum(array_slice($colWidths, 0, 4));

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 40,
        ]);

        $hFont = ['bold' => true, 'size' => 10];
        $hCell = ['valign' => 'center'];
        $dFont = ['size' => 10];
        $dCell = ['valign' => 'center'];

        $table->addRow(400);
        $table->addCell($colWidths[0], $hCell)->addText('Nomor', $hFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[1], $hCell)->addText('Bulan', $hFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[2], $hCell)->addText('Jumlah Pasien', $hFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[3], $hCell)->addText('Tindakan Intervensi', $hFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[4], $hCell)->addText('Pemeriksaan Lanjutan/Lab', $hFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);

        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        foreach ($monthNames as $i => $name) {
            $table->addRow(260);
            $table->addCell($colWidths[0], $dCell)->addText((string) ($i + 1), $dFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
            $table->addCell($colWidths[1], $dCell)->addText($name, $dFont, ['alignment' => Jc::START,  'spaceAfter' => 0, 'spaceBefore' => 0]);
            $table->addCell($colWidths[2], $dCell)->addText((string) $months[$i], $dFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
            $table->addCell($colWidths[3], $dCell)->addText('', $dFont, ['spaceAfter' => 0, 'spaceBefore' => 0]);
            $table->addCell($colWidths[4], $dCell)->addText('', $dFont, ['spaceAfter' => 0, 'spaceBefore' => 0]);
        }

        $table->addRow(260);
        $table->addCell($colWidths[0] + $colWidths[1], array_merge($dCell, ['gridSpan' => 2]))
            ->addText('Total', ['bold' => true, 'size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[2], $dCell)->addText((string) $total, $dFont, ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[3], $dCell)->addText('', $dFont, ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $table->addCell($colWidths[4], $dCell)->addText('', $dFont, ['spaceAfter' => 0, 'spaceBefore' => 0]);

        // ─── TANDA TANGAN ─────────────────────────────────────────────────
        $section->addText(' ', ['size' => 10], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText('Sumenep, ' . $exportDate, ['size' => 11]);
        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText('Penanggung Jawab', ['size' => 11]);

        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText($owner, ['size' => 11]);
        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText('SIP. 503/206/SIIP/VII/2022', ['size' => 11]);

        // ─── Output ───────────────────────────────────────────────────────
        $tmpFile = tempnam(sys_get_temp_dir(), 'rekap_') . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tmpFile);

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="Rekap_Kunjungan_' . $year . '.docx"',
        ]);
    }

    private function addLabelValue($section, string $label, string $value): void
    {
        $p = $section->addTextRun(['spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText($label, ['bold' => true, 'size' => 11]);
        $p->addText($value, ['size' => 11]);
    }

    public function rekapBulanan(int $year, int $month): Response
    {
        $setting = Setting::query()->first();

        $visits = Visit::query()
            ->with('patien')
            ->whereYear('visited_at', $year)
            ->whereMonth('visited_at', $month)
            ->get();

        $patienIds = $visits->pluck('patien_id')->unique();
        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $newPatienIds = [];
        foreach ($patienIds as $pid) {
            $hasPrev = Visit::query()
                ->where('patien_id', $pid)
                ->where('visited_at', '<', $periodStart)
                ->exists();
            if (! $hasPrev) {
                $newPatienIds[] = $pid;
            }
        }

        $baruL = $visits->filter(fn($v) => in_array($v->patien_id, $newPatienIds) && $v->patien?->gender === 'L')->count();
        $baruP = $visits->filter(fn($v) => in_array($v->patien_id, $newPatienIds) && $v->patien?->gender === 'P')->count();
        $lamaL = $visits->filter(fn($v) => ! in_array($v->patien_id, $newPatienIds) && $v->patien?->gender === 'L')->count();
        $lamaP = $visits->filter(fn($v) => ! in_array($v->patien_id, $newPatienIds) && $v->patien?->gender === 'P')->count();

        $owner = $setting?->owner ?? '';
        $sipNumber = $setting?->sip_number ?? '';
        $address = $setting?->address ?? '';
        $telephone = $setting?->telephone ?? '';
        $business = $setting?->business ?? 'Praktek Keperawatan Mandiri';
        $icon = $setting?->icon ?? '';
        $city = $address ? trim(preg_split('/[,\n]/', $address)[0]) : 'Kota';
        $exportDate = Carbon::now()->translatedFormat('d F Y');

        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $monthName = mb_strtoupper($monthNames[$month - 1]);

        // ─── Setup dokumen ────────────────────────────────────────────────
        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(12);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => (int) (self::CM * 1),
            'marginRight' => (int) (self::CM * 1.5),
            'marginBottom' => (int) (self::CM * 1),
            'marginLeft' => (int) (self::CM * 1.5),
        ]);

        // ─── KOP SURAT ───────────────────────────────────────────────────
        if ($icon && file_exists(public_path($icon))) {
            $section->addImage(public_path($icon), [
                'width' => 80,
                'height' => 80,
                'wrappingStyle' => 'square',
                'positioning' => 'absolute',
                'posHorizontal' => Image::POSITION_HORIZONTAL_LEFT,
                'posHorizontalRel' => 'margin',
                'posVertical' => Image::POSITION_VERTICAL_TOP,
                'posVerticalRel' => 'line',
            ]);
        }

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText(mb_strtoupper($business), ['bold' => true, 'size' => 14]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText(mb_strtoupper($owner), ['bold' => true, 'underline' => Font::UNDERLINE_SINGLE, 'size' => 14]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText($sipNumber, ['size' => 12]);

        $p = $section->addTextRun(['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0]);
        $p->addText($address, ['size' => 12]);

        $p = $section->addTextRun([
            'alignment' => Jc::CENTER,
            'spaceAfter' => 0,
            'spaceBefore' => 0,
            'borderBottomSize' => 12,
            'borderBottomColor' => '000000',
        ]);
        $p->addText(str_repeat(' ', 20) . 'NO. HP/WA: ' . $telephone . str_repeat(' ', 20), ['size' => 11]);

        $section->addText(' ', ['size' => 6], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        // ─── TABEL ────────────────────────────────────────────────────────
        $totalW = 10206;
        $colL = (int) ($totalW * 0.05);  // kolom L/P (sempit)
        $colVal = (int) ($totalW * 0.45);  // kolom nilai (lebar)
        // totalW = colL + colVal + colL + colVal
        $colVal = (int) (($totalW - ($colL * 2)) / 2);

        $hFont = ['bold' => true, 'size' => 12];
        $dFont = ['size' => 12];
        $hCell = ['valign' => 'center'];
        $dCell = ['valign' => 'center'];
        $green = array_merge($hCell, ['bgColor' => '92D050']);
        $pStyle = ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'spaceBefore' => 0];

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 60,
        ]);

        // Row 1: NAMA BULAN
        $table->addRow(440);
        $table->addCell($totalW, array_merge($hCell, ['gridSpan' => 4]))
            ->addText($monthName, $hFont, $pStyle);

        // Row 2: UMUM
        $table->addRow(440);
        $table->addCell($totalW, array_merge($hCell, ['gridSpan' => 4]))
            ->addText('UMUM', $hFont, $pStyle);

        // Row 3: BARU | LAMA (hijau)
        $table->addRow(440);
        $table->addCell($colL + $colVal, array_merge($green, ['gridSpan' => 2]))
            ->addText('BARU', $hFont, $pStyle);
        $table->addCell($colL + $colVal, array_merge($green, ['gridSpan' => 2]))
            ->addText('LAMA', $hFont, $pStyle);

        // Row 4: L | baruL | L | lamaL
        $table->addRow(440);
        $table->addCell($colL, $dCell)->addText('L', $dFont, $pStyle);
        $table->addCell($colVal, $dCell)->addText((string) $baruL, $dFont, $pStyle);
        $table->addCell($colL, $dCell)->addText('L', $dFont, $pStyle);
        $table->addCell($colVal, $dCell)->addText((string) $lamaL, $dFont, $pStyle);

        // Row 5: P | baruP | P | lamaP
        $table->addRow(440);
        $table->addCell($colL, $dCell)->addText('P', $dFont, $pStyle);
        $table->addCell($colVal, $dCell)->addText((string) $baruP, $dFont, $pStyle);
        $table->addCell($colL, $dCell)->addText('P', $dFont, $pStyle);
        $table->addCell($colVal, $dCell)->addText((string) $lamaP, $dFont, $pStyle);

        // ─── TANDA TANGAN ─────────────────────────────────────────────────
        $section->addText(' ', ['size' => 10], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText($city . ', ' . $exportDate, ['size' => 11]);
        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText('Penanggung Jawab', ['size' => 11]);

        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $section->addText(' ', ['size' => 11], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText($owner, ['size' => 11]);
        $section->addTextRun(['alignment' => Jc::END, 'spaceAfter' => 0, 'spaceBefore' => 0])
            ->addText('SIP. ' . $sipNumber, ['size' => 11]);

        // ─── Output ───────────────────────────────────────────────────────
        $tmpFile = tempnam(sys_get_temp_dir(), 'rekap_bulanan_') . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tmpFile);

        $content = file_get_contents($tmpFile);
        @unlink($tmpFile);

        $filename = 'Rekap_' . $monthName . '_' . $year . '.docx';

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
