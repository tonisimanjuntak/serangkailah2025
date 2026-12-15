<?php
ini_set('memory_limit', '256M');

class MYPDF extends TCPDF {
	public function Header() {
		$this->SetMargins(15, 40, 15);
		$this->SetHeaderMargin(8);
		$this->SetFooterMargin(15);
	}

	public function Footer() {
		$this->SetY(-15);
		$this->SetFont('helvetica', 'I', 8);
		$fot = '<table border="0" width="100%"><tr>'
			 . '<td width="50%" align="left">Tgl Cetak: ' . date('d-m-Y') . '</td>'
			 . '<td width="50%" align="right">Halaman ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages() . '</td>'
			 . '</tr></table>';
		$this->writeHTML($fot, true, false, false, false, '');
	}
}

$pdf = new MYPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistem Inventaris');
$pdf->SetTitle('Berita Acara Pemeriksaan Fisik Persediaan - ' . $namaruangan);
$pdf->SetMargins(15, 40, 15);
$pdf->SetAutoPageBreak(TRUE, 18);
$pdf->AddPage('P', 'A4');

$timestamp  = strtotime($tglpersediaan);
$namaHari   = hari($tglpersediaan);
$tglLengkap = tglindonesialengkap($tglpersediaan);
$tglHuruf   = terbilang((int)date('j', $timestamp), 2);
$namaBulan  = bulan((int)date('n', $timestamp));
$thnHuruf   = terbilang((int)date('Y', $timestamp), 2);

$headerHtml = '
	<table border="0" width="100%" cellpadding="2">
		<tr>
			<td style="text-align:center; font-size:13px; font-weight:bold;">BERITA ACARA PEMERIKSAAN FISIK PERSEDIAAN</td>
		</tr>
		<tr>
			<td style="text-align:center; font-size:12px; font-weight:bold;">' . htmlspecialchars($namaruangan, ENT_QUOTES, 'UTF-8') . '</td>
		</tr>
		<tr>
			<td style="text-align:center; font-size:10px; font-weight:bold;">PER ' . strtoupper($tglLengkap) . '</td>
		</tr>
	</table>
';

$pdf->SetFont('times', '', 10);
$pdf->writeHTML($headerHtml, true, false, false, false, '');

$introHtml = '
	<p style="font-size:10px; text-align:justify; line-height:1.4;">
		Pada hari ini, <b>' . htmlspecialchars($namaHari, ENT_QUOTES, 'UTF-8') . '</b> tanggal <b>' . htmlspecialchars($tglHuruf, ENT_QUOTES, 'UTF-8') . '</b> bulan <b>' . htmlspecialchars($namaBulan, ENT_QUOTES, 'UTF-8') . '</b> tahun <b>' . htmlspecialchars($thnHuruf, ENT_QUOTES, 'UTF-8') . '</b>, kami telah melakukan pemeriksaan persediaan fisik pada <b>' . htmlspecialchars($namaruangan, ENT_QUOTES, 'UTF-8') . '</b> dengan rincian sebagai berikut:
	</p>
';
$pdf->writeHTML($introHtml, true, false, false, false, '');

$table = '
	<table border="1" width="100%" cellpadding="4">
		<thead>
			<tr style="background-color:#d9d9d9; font-size:9px; font-weight:bold;">
				<th width="5%" style="text-align:center;">No</th>
				<th width="33%" style="text-align:center;">Kelompok/Nama Barang</th>
				<th width="9%" style="text-align:center;">Volume</th>
				<th width="11%" style="text-align:center;">Satuan</th>
				<th width="14%" style="text-align:center;">Harga Satuan (Rp)</th>
				<th width="16%" style="text-align:center;">Jumlah Harga (Rp)</th>
				<th width="12%" style="text-align:center;">Ket</th>
			</tr>
		</thead>
		<tbody>
';

$no = 1;
if (!empty($kelompok_list)) {
	foreach ($kelompok_list as $kelompok) {
		$table .= '
			<tr style="background-color:#efefef; font-size:9px; font-weight:bold;">
				<td width="5%" style="text-align:center;"></td>
				<td width="95%" colspan="6" style="text-align:left;">' . htmlspecialchars($kelompok['namakelompok'], ENT_QUOTES, 'UTF-8') . '</td>
			</tr>
		';

		foreach ($kelompok['items'] as $item) {
			$table .= '
				<tr style="font-size:9px;">
					<td width="5%" style="text-align:center;">' . $no++ . '</td>
					<td width="33%" style="text-align:left;">' . htmlspecialchars($item->namabarang, ENT_QUOTES, 'UTF-8') . '</td>
					<td width="9%" style="text-align:center;">' . number_format($item->volume, 0, ',', '.') . '</td>
					<td width="11%" style="text-align:center;">' . htmlspecialchars($item->satuan, ENT_QUOTES, 'UTF-8') . '</td>
					<td width="14%" style="text-align:right;">' . number_format($item->hargasatuan, 0, ',', '.') . '</td>
					<td width="16%" style="text-align:right;">' . number_format($item->jumlahharga, 0, ',', '.') . '</td>
					<td width="12%" style="text-align:left;">' . htmlspecialchars($item->ket, ENT_QUOTES, 'UTF-8') . '</td>
				</tr>
			';
		}

		$table .= '
			<tr style="background-color:#f8f8f8; font-size:9px; font-weight:bold;">
				<td width="72%" colspan="5" style="text-align:right;">TOTAL ' . htmlspecialchars(strtoupper($kelompok['namakelompok']), ENT_QUOTES, 'UTF-8') . '</td>
				<td width="16%" style="text-align:right;">' . number_format($kelompok['subtotal'], 0, ',', '.') . '</td>
				<td width="12%"></td>
			</tr>
		';
	}

	$table .= '
		<tr style="background-color:#d9d9d9; font-size:9.5px; font-weight:bold;">
			<td width="72%" colspan="5" style="text-align:right;">TOTAL KESELURUHAN</td>
			<td width="16%" style="text-align:right;">' . number_format($total_keseluruhan, 0, ',', '.') . '</td>
			<td width="12%"></td>
		</tr>
	';
} else {
	$table .= '
		<tr style="font-size:9px; font-weight:bold;">
			<td width="100%" colspan="7" style="text-align:center;">Data persediaan tidak ditemukan pada tanggal tersebut...</td>
		</tr>
	';
}

$table .= '</tbody></table>';

$pdf->SetFont('times', '', 9);
$pdf->writeHTML($table, true, false, false, false, '');

$jabatan_ks           = $ttd_ks ? $ttd_ks->jabatan : 'Kepala Sekolah';
$namapenandatangan_ks = $ttd_ks ? $ttd_ks->namapenandatangan : '';
$golongan_ks          = $ttd_ks ? $ttd_ks->golongan : '';
$nip_ks               = $ttd_ks ? $ttd_ks->nip : '';

$jabatan_pb           = $ttd_pb ? $ttd_pb->jabatan : 'Pengurus Barang';
$namapenandatangan_pb = $ttd_pb ? $ttd_pb->namapenandatangan : '';
$golongan_pb          = $ttd_pb ? $ttd_pb->golongan : '';
$nip_pb               = $ttd_pb ? $ttd_pb->nip : '';

$closingHtml = '
	<table border="0" width="100%" cellpadding="2" nobr="true">
		<tr>
			<td colspan="5" style="font-size:10px; text-align:justify; padding-bottom:10px;">
				Demikian Berita Acara Pemeriksaan Fisik Persediaan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.
			</td>
		</tr>
		<tr style="font-size:10px;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center;"></td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center;">Deli Serdang, ' . htmlspecialchars($tglLengkap, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="5%"></td>
		</tr>
		<tr style="font-size:10px;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center;"></td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center;">Diketahui Oleh,</td>
			<td width="5%"></td>
		</tr>
		<tr style="font-size:10px;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center;">' . htmlspecialchars($jabatan_pb, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center;">' . htmlspecialchars($jabatan_ks, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="5%"></td>
		</tr>
		<tr><td colspan="5">&nbsp;</td></tr>
		<tr><td colspan="5">&nbsp;</td></tr>
		<tr><td colspan="5">&nbsp;</td></tr>
		<tr style="font-size:10px; font-weight:bold;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center; text-decoration:underline;">' . htmlspecialchars($namapenandatangan_pb, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center; text-decoration:underline;">' . htmlspecialchars($namapenandatangan_ks, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="5%"></td>
		</tr>
		<tr style="font-size:9px;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center;">' . htmlspecialchars($golongan_pb, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center;">' . htmlspecialchars($golongan_ks, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="5%"></td>
		</tr>
		<tr style="font-size:10px; font-weight:bold;">
			<td width="5%"></td>
			<td width="35%" style="text-align:center;">NIP. ' . htmlspecialchars($nip_pb, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="20%"></td>
			<td width="35%" style="text-align:center;">NIP. ' . htmlspecialchars($nip_ks, ENT_QUOTES, 'UTF-8') . '</td>
			<td width="5%"></td>
		</tr>
	</table>
';

$pdf->SetFont('times', '', 10);
$pdf->writeHTML($closingHtml, true, false, false, false, '');

$pdf->Output('laporan_ba_persediaan_' . $tglpersediaan . '.pdf', 'I');
?>
