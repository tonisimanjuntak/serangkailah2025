<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan-ba-persediaan-" . $tglpersediaan . ".xls");

$namaHari   = hari($tglpersediaan);
$tglLengkap = tglindonesialengkap($tglpersediaan);

$output = '
<table border="0" width="100%">
	<tr><td colspan="7" style="text-align:center; font-size:14px; font-weight:bold;">DINAS PENDIDIKAN KABUPATEN DELI SERDANG</td></tr>
	<tr><td colspan="7" style="text-align:center; font-size:13px; font-weight:bold;">' . htmlspecialchars($namaruangan, ENT_QUOTES, 'UTF-8') . '</td></tr>';
if (!empty($alamatruangan)) {
	$output .= '<tr><td colspan="7" style="text-align:center; font-size:10px;">' . htmlspecialchars($alamatruangan, ENT_QUOTES, 'UTF-8') . '</td></tr>';
}
$output .= '
	<tr><td colspan="7" style="text-align:center; font-size:14px; font-weight:bold;">BERITA ACARA PERSEDIAAN BARANG</td></tr>
	<tr><td colspan="7" style="text-align:center; font-size:11px; font-weight:bold;">PER ' . strtoupper($tglLengkap) . ' (TAHUN ANGGARAN ' . htmlspecialchars($tahunanggaran, ENT_QUOTES, 'UTF-8') . ')</td></tr>
	<tr><td colspan="7">&nbsp;</td></tr>
	<tr><td colspan="7" style="text-align:left; font-size:11px;">Pada hari ini ' . htmlspecialchars($namaHari, ENT_QUOTES, 'UTF-8') . ', tanggal ' . htmlspecialchars($tglLengkap, ENT_QUOTES, 'UTF-8') . ', bertempat di ' . htmlspecialchars($namaruangan, ENT_QUOTES, 'UTF-8') . ', telah dilakukan pencatatan/pemeriksaan barang persediaan Tahun Anggaran ' . htmlspecialchars($tahunanggaran, ENT_QUOTES, 'UTF-8') . ' dengan rincian sebagai berikut:</td></tr>
	<tr><td colspan="7">&nbsp;</td></tr>
</table>';

$output .= '
<table border="1" width="100%" cellpadding="4">
	<thead>
		<tr style="background-color:#d9d9d9; font-size:11px; font-weight:bold;">
			<th style="text-align:center;">No</th>
			<th style="text-align:center;">Kelompok/Nama Barang</th>
			<th style="text-align:center;">Volume</th>
			<th style="text-align:center;">Satuan</th>
			<th style="text-align:center;">Harga Satuan (Rp)</th>
			<th style="text-align:center;">Jumlah Harga (Rp)</th>
			<th style="text-align:center;">Ket</th>
		</tr>
	</thead>
	<tbody>';

$no = 1;
if (!empty($kelompok_list)) {
	foreach ($kelompok_list as $kelompok) {
		$output .= '
			<tr style="background-color:#efefef; font-size:11px; font-weight:bold;">
				<td style="text-align:center;"></td>
				<td colspan="6" style="text-align:left;">' . htmlspecialchars($kelompok['namakelompok'], ENT_QUOTES, 'UTF-8') . '</td>
			</tr>';

		foreach ($kelompok['items'] as $item) {
			$output .= '
				<tr style="font-size:11px;">
					<td style="text-align:center;">' . $no++ . '</td>
					<td style="text-align:left;">' . htmlspecialchars($item->namabarang, ENT_QUOTES, 'UTF-8') . '</td>
					<td style="text-align:center;">' . $item->volume . '</td>
					<td style="text-align:center;">' . htmlspecialchars($item->satuan, ENT_QUOTES, 'UTF-8') . '</td>
					<td style="text-align:right;">' . $item->hargasatuan . '</td>
					<td style="text-align:right;">' . $item->jumlahharga . '</td>
					<td style="text-align:left;">' . htmlspecialchars($item->ket, ENT_QUOTES, 'UTF-8') . '</td>
				</tr>';
		}

		$output .= '
			<tr style="background-color:#f8f8f8; font-size:11px; font-weight:bold;">
				<td colspan="5" style="text-align:right;">TOTAL ' . htmlspecialchars(strtoupper($kelompok['namakelompok']), ENT_QUOTES, 'UTF-8') . '</td>
				<td style="text-align:right;">' . $kelompok['subtotal'] . '</td>
				<td></td>
			</tr>';
	}

	$output .= '
		<tr style="background-color:#d9d9d9; font-size:11px; font-weight:bold;">
			<td colspan="5" style="text-align:right;">TOTAL KESELURUHAN</td>
			<td style="text-align:right;">' . $total_keseluruhan . '</td>
			<td></td>
		</tr>';
} else {
	$output .= '
		<tr style="font-size:11px; font-weight:bold;">
			<td colspan="7" style="text-align:center;">Data persediaan tidak ditemukan pada tanggal tersebut...</td>
		</tr>';
}

$output .= '</tbody></table>';

$jabatan_ks           = $ttd_ks ? $ttd_ks->jabatan : 'Kepala Sekolah';
$namapenandatangan_ks = $ttd_ks ? $ttd_ks->namapenandatangan : '';
$golongan_ks          = $ttd_ks ? $ttd_ks->golongan : '';
$nip_ks               = $ttd_ks ? $ttd_ks->nip : '';

$jabatan_pb           = $ttd_pb ? $ttd_pb->jabatan : 'Pengurus Barang';
$namapenandatangan_pb = $ttd_pb ? $ttd_pb->namapenandatangan : '';
$golongan_pb          = $ttd_pb ? $ttd_pb->golongan : '';
$nip_pb               = $ttd_pb ? $ttd_pb->nip : '';

$output .= '
<br>
<table border="0" width="100%">
	<tr><td colspan="7" style="font-size:11px;">Demikian Berita Acara Persediaan Barang ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</td></tr>
	<tr><td colspan="7">&nbsp;</td></tr>
	<tr style="font-size:11px;">
		<td></td>
		<td colspan="2" style="text-align:center;"></td>
		<td></td>
		<td colspan="3" style="text-align:center;">Deli Serdang, ' . htmlspecialchars($tglLengkap, ENT_QUOTES, 'UTF-8') . '</td>
	</tr>
	<tr style="font-size:11px;">
		<td></td>
		<td colspan="2" style="text-align:center;"></td>
		<td></td>
		<td colspan="3" style="text-align:center;">Diketahui Oleh,</td>
	</tr>
	<tr style="font-size:11px;">
		<td></td>
		<td colspan="2" style="text-align:center;">' . htmlspecialchars($jabatan_pb, ENT_QUOTES, 'UTF-8') . '</td>
		<td></td>
		<td colspan="3" style="text-align:center;">' . htmlspecialchars($jabatan_ks, ENT_QUOTES, 'UTF-8') . '</td>
	</tr>
	<tr><td colspan="7">&nbsp;</td></tr>
	<tr><td colspan="7">&nbsp;</td></tr>
	<tr><td colspan="7">&nbsp;</td></tr>
	<tr style="font-size:11px; font-weight:bold;">
		<td></td>
		<td colspan="2" style="text-align:center;">' . htmlspecialchars($namapenandatangan_pb, ENT_QUOTES, 'UTF-8') . '</td>
		<td></td>
		<td colspan="3" style="text-align:center;">' . htmlspecialchars($namapenandatangan_ks, ENT_QUOTES, 'UTF-8') . '</td>
	</tr>
	<tr style="font-size:10px;">
		<td></td>
		<td colspan="2" style="text-align:center;">' . htmlspecialchars($golongan_pb, ENT_QUOTES, 'UTF-8') . '</td>
		<td></td>
		<td colspan="3" style="text-align:center;">' . htmlspecialchars($golongan_ks, ENT_QUOTES, 'UTF-8') . '</td>
	</tr>
	<tr style="font-size:11px; font-weight:bold;">
		<td></td>
		<td colspan="2" style="text-align:center;">NIP. ' . htmlspecialchars($nip_pb, ENT_QUOTES, 'UTF-8') . '</td>
		<td></td>
		<td colspan="3" style="text-align:center;">NIP. ' . htmlspecialchars($nip_ks, ENT_QUOTES, 'UTF-8') . '</td>
	</tr>
</table>';

echo $output;
?>
