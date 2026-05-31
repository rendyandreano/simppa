<?php
//Bagian Tanggal

use App\Models\DaftarManager;
use App\Models\Pegawai;
use App\Models\Perencanaanmodel;
use App\Models\PerencanaanApprovalmodel;

function tgl_full($tgl, $jenis)
{
	$hari_h = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
	$tg = date("d", strtotime($tgl));
	$bln = date("m", strtotime($tgl));
	$bln2 = date("m", strtotime($tgl));
	$thn = date("Y", strtotime($tgl));
	$bln_h = array('01' => "Januari", "02" => "Februari", "03" => "Maret", "04" => "April", "05" => "Mei", "06" => "Juni", "07" => "Juli", "08" => "Agustus", "09" => "September", "10" => "Oktober", "11" => "Nopember", "12" => "Desember");
	$bln = $bln_h[$bln];
	$hari = $hari_h[date("w", strtotime($tgl))];

	$jam = date('H');
	$menit = date('i');
	$detik = date('s');

	$get_jam = date("H", strtotime($tgl));
	$get_menit = date("i", strtotime($tgl));
	$get_detik = date("s", strtotime($tgl));

	$zero_jam = '00';
	$zero_menit = '00';
	$zero_detik = '00';

	if ($jenis == '0') {
		$print = $tg . ' ' . $bln . ' ' . $thn;
	} else if ($jenis == '1') {
		$print = $hari . ', ' . $tg . ' ' . $bln . ' ' . $thn;
	} else if ($jenis == '2') {
		$print = $thn . '-' . $bln2 . '-' . $tg;
	} else if ($jenis == '3') {
		$print = $tg . "/" . $bln2;
	} else if ($jenis == '4') {
		$print = strtotime($tgl);
	} else if ($jenis == '5') {
		$print = $thn . "-" . $bln2 . "-" . $tg . " " . $jam . ":" . $menit . ":" . $detik;
	} else if ($jenis == '6') {
		$print = $thn . "-" . $bln2 . "-" . $tg . " " . $get_jam . ":" . $get_menit . ":" . $get_detik;
	} else if ($jenis == '7') {
		$print = $thn . "-" . $bln2 . "-" . $tg . " " . $zero_jam . ":" . $zero_menit . ":" . $zero_detik;
	} else if ($jenis == '98') {
		$print = $tg . "-" . $bln2 . "-" . $thn;
	} else if ($jenis == '99') {
		$print = $thn . "-" . $bln2 . "-" . $tg;
	} else if ($jenis == 'hari') {
		$print = $hari;
	} else {
		$print = $tg . '-' . $bln2 . '-' . $thn;
	}
	return $print;
}

if (!function_exists("getMilisecond")) {
	function getMilisecond()
	{
		$date = date("Ymdhis") . microtime();
		$date = str_replace(" ", "", $date);
		$date = str_replace(".", "", $date);
		return $date;
	}
}
function date_range($tgl_awal, $tgl_akhir)
{
	$hari = date('j', strtotime($tgl_awal));
	$hari2 = date('j', strtotime($tgl_akhir));

	$bln = date('m', strtotime($tgl_awal));
	$bln2 = date('m', strtotime($tgl_akhir));

	$thn = date('Y', strtotime($tgl_awal));
	$thn2 = date('Y', strtotime($tgl_akhir));

	if ($thn == $thn2) {
		if ($bln == $bln2) {
			if ($hari == $hari2) {
				$tahun = $hari . ' ' . bln_tostr($bln) . ' ' . $thn;
			} else {
				$tahun = $hari . ' - ' . $hari2 . ' ' . bln_tostr($bln) . ' ' . $thn;
			}
		} else {
			$tahun = $hari . ' ' . bln_tostr($bln) . ' - ' . $hari2 . ' ' . bln_tostr($bln2) . ' ' . $thn;
		}
	} else {
		$tahun = $hari . ' ' . bln_tostr($bln) . ' ' . $thn . ' - ' . $hari2 . ' ' . bln_tostr($bln2) . ' ' . $thn2;
	}

	return $tahun;
}

function bln_tostr($bln = '')
{
	$bln_h = array('01' => "Januari", "02" => "Februari", "03" => "Maret", "04" => "April", "05" => "Mei", "06" => "Juni", "07" => "Juli", "08" => "Agustus", "09" => "September", "10" => "Oktober", "11" => "Nopember", "12" => "Desember");

	return $bln_h[sprintf("%02d", $bln)];
}
function get_menu($id)
{
	// dd($id);
	if ($id == '0') {
		$data = 'Menu Parent';
	} else {
		$query = DB::table('menu')->where('id', $id)->first();
		$data = $query->nama;
	}
	return strtoupper($data);
}
function date_db($value, $reverse = false, $ver = 1)
{
	/* date format on $value d/m/Y */
	if ($ver == 1) {
		if ($reverse) { // Y-m-d to d/m/Y
			$date = explode("-", $value);
			return implode("/", array_reverse($date));
		} else { // d/m/Y to Y-m-d
			$date = explode("/", $value);
			return implode("-", array_reverse($date));
		}
	}
	/* date format on $value d-m-Y */ else if ($ver == 2) {
		if ($reverse) { // Y-m-d to d-m-Y
			$date = explode("-", $value);
			return implode("-", array_reverse($date));
		} else { // d-m-Y to Y-m-d
			$date = explode("-", $value);
			return implode("-", array_reverse($date));
		}
	}
}

/* data format */
function format_tampil_data_barang($data, $sparator = " ")
{
	if (is_array($data)) {
		return "$data[kode_barang] - " . $sparator . $data['nama_barang'];
	} else {
		if (!is_null($data)) {
			return "$data->kode_barang - " . $sparator . $data->nama_barang;
		}
	}
	return "None";
}

function format_tampil_data_pelanggan($data, $sparator = " - ")
{
	if (is_array($data)) {
		if ($data['pic'] == "") {
			return "$data[nama]";
		} else {
			return "$data[nama]" . $sparator . $data['pic'];
		}
	} else {
		if (!is_null($data)) {
			if ($data->pic == "") {
				return $data->nama;
			} else {
				return $data->nama . $sparator . $data->pic;
			}
		}
	}
	return "None";
}

function nomor_pembelian($data, $sparator = "")
{
	if (is_array($data)) {
		if (isset($data['no_order'])) {
			return "$data[no_order]" . $sparator . $data['sufix_no_faktur'];
		}
		return "$data[no_faktur]" . $sparator . $data['sufix_no_faktur'];
	} else {
		if (!is_null($data)) {

			if (isset($data->no_order)) {
				return "$data->no_order" . $sparator . $data->sufix_no_faktur;
			}
			return "$data->no_faktur" . $sparator . $data->sufix_no_faktur;
		}
	}

	return "None";
}

function nomor_surat_jalan($data, $sparator = "")
{
	if (is_array($data)) {
		return "$data[no_surat]" . $sparator . $data['sufix_no_surat'];
	} else {
		if (!is_null($data)) {
			return "$data->no_surat" . $sparator . $data->sufix_no_surat;
		}
	}

	return "None";
}


/* end : data format */

// Bagian Uang
function rupiah($uang)
{
	if (is_numeric($uang)) {
		$uang = number_format($uang, 0);
	} else {
		$uang = 0;
	}
	return $uang;
}

function rupiah2($uang, $decimal = 0)
{
	if (is_numeric($uang)) {
		$uang = number_format($uang, $decimal, ",", ".");
	} else {
		$uang = $uang;
	}

	return $uang;
}


function rounding($number, $decimal)
{
	return round((float)$number, $decimal);
}
function bulan($kode = null)
{
	$bulan = array(
		'01' => 'Januari',
		'02' => 'Februari',
		'03' => 'Maret',
		'04' => 'April',
		'05' => 'Mei',
		'06' => 'Juni',
		'07' => 'Juli',
		'08' => 'Agustus',
		'09' => 'September',
		'10' => 'Oktober',
		'11' => 'November',
		'12' => 'Desember',
	);
	if (isset($kode)) {
		$bul = $bulan[$kode];
	} else {
		$bul = $bulan;
	}
	return $bul;
}
function format_angka($var)
{
	if (is_numeric($var)) {
		$var = number_format($var, 0, '.', '.');
	} else {
		$var = 0;
	}

	return $var;
}

function format_angkav2($var)
{
	if (is_numeric($var)) {

		if (floor($var) != $var) {
			$var = number_format($var, 2, '.', '.');
		} else {
			$var = number_format($var, 0, '.', '.');
		}
	} else {
		$var = 0;
	}

	return $var;
}

function terbilang($number, $currency = 'Rupiah')
{
	$before_comma = trim(to_word($number));
	$after_comma = trim(comma($number));
	return ucwords($results = $before_comma . " " . $currency);
}

function to_word($number)
{
	$words = "";
	$arr_number = array(
		"",
		"satu",
		"dua",
		"tiga",
		"empat",
		"lima",
		"enam",
		"tujuh",
		"delapan",
		"sembilan",
		"sepuluh",
		"sebelas"
	);

	if ($number < 12) {
		$words = "" . $arr_number[$number];
	} else if ($number < 20) {
		$words = to_word($number - 10) . " belas";
	} else if ($number < 100) {
		$words = to_word($number / 10) . " puluh " . to_word($number % 10);
	} else if ($number < 200) {
		$words = "seratus " . to_word($number - 100);
	} else if ($number < 1000) {
		$words = to_word($number / 100) . " ratus " . to_word($number % 100);
	} else if ($number < 2000) {
		$words = "seribu " . to_word($number - 1000);
	} else if ($number < 1000000) {
		$words = to_word($number / 1000) . " ribu " . to_word($number % 1000);
	} else if ($number < 1000000000) {
		$words = to_word($number / 1000000) . " juta " . to_word($number % 1000000);
	} else if ($number < 1000000000000) {
		$words = to_word($number / 1000000000) . " milyar " . to_word($number % 1000000000);
	} else {
		$words = "undefined";
	}
	return $words;
}

function comma($number)
{
	$after_comma = stristr($number, ',');
	$arr_number = array(
		"nol",
		"satu",
		"dua",
		"tiga",
		"empat",
		"lima",
		"enam",
		"tujuh",
		"delapan",
		"sembilan"
	);

	$results = "";
	$length = strlen($after_comma);
	$i = 1;
	while ($i < $length) {
		$get = substr($after_comma, $i, 1);
		$results .= " " . $arr_number[$get];
		$i++;
	}
	return $results;
}


// ------------------------- Status -----------------------------


if (!function_exists("isNullOrEmptyString")) {
	function isNullOrEmptyString($str)
	{
		return (!isset($str) || trim($str) === "");
	}
}
if (!function_exists("countday")) {
	function countday($start_date)
	{
		$awal_day  = strtotime($start_date);
		$akhir_day = time(); //Mengambil waktu sekarang
		$day  = (is_null($start_date)) ? 0 : $akhir_day - $awal_day;
		$days_diff = floor(((abs($day)) / (60 * 60 * 24)));
		return $days_diff;
	}
}



// ----------- Lain ----------------------


function pembagi($var, $var2)
{
	return round((float)$var / (float)$var2, 3);
}

function get_null($var)
{
	return ($var == 0) ? "" : $var;
}

function get_empty($var)
{
	return ($var == '') ? "" : " " . $var;
}

function get_stripe($var)
{
	$count = count($var);
	$list = "";
	for ($i = 1; $i <= $count; $i++) {
		if ($i == $count) {
			$list .= ($var[$i - 1] != '') ? $var[$i - 1] : "";
		} else {
			$list .= ($var[$i - 1] != '') ? $var[$i - 1] . " - " : "";
		}
	}

	return $list;
}


function enc($n)
{
	$encript = base64_encode(base64_encode($n));
	return $encript;
}
function dec($n)
{
	$decrtip = base64_decode(base64_decode($n));
	return $decrtip;
}
function group_menu($kode)
{

	if ($kode == '0') {
		$status = 'menu Parent';
	} else {
		$query = DB::table('menu')
			->where('id', $kode)
			->first();
		$status = $query->nama;
	}
	return $status;
}

function cek_vp($grade)
{
	$cekVPManager = DaftarManager::where('nik', auth()->user()->nik)->where('status', 'VP')->first();
	$cekSVPManager = DaftarManager::where('nik', auth()->user()->nik)->where('status', 'SVP')->first();

	$grade = substr($grade, 0, 2);
	if ($grade == '10' || $cekSVPManager != null) {
		$tampil = "SVP USER";
	} else if ($grade == '20' || $grade == '21' || $cekVPManager != null) {
		$tampil = "VP USER";
	} else {
		$tampil = "USER";
	}
	// echo $cekVPManager;
	return $tampil;
}
function gradeManager()
{
	$unit =  env('G_MANAGER', '20F');
	return $unit;
}
function lokasi()
{
	$lokasi =  config('app.lokasi');
	// dd($lokasi);
	return $lokasi;
}
function gradeGM()
{
	$unit =  env('G_GM', '10D');
	return $unit;
}
// cara panggil vp
function get_nik_vp()
{

	// TODO : cek di unit mana, dan gradenya management
	$auth = auth()->user();
	// TODO : jika dia ada vp
	$get_vp = Pegawai::where('unit_id', $auth->pegawai->unit_id)->where('grade', gradeManager())->first();
	if (isset($get_vp)) {
		$nik = $get_vp;
	} else {
		$nik  = DaftarManager::where('unit_id', $auth->pegawai->unit_id)->where('status', 'VP')->first();
	}
	return $nik;
}
//cara panggil nik svp
function get_nik_svp()
{
	$auth = auth()->user();
	$get_svp = DB::table('data_pegawai')->where('idKomp', $auth->pegawai->idKomp)->where('grade', gradeGM())->first();
	// dd($get_svp);
	if ($get_svp != null) {
		$nik = $get_svp;
	} else {
		$nik = DaftarManager::where('unit_id', $auth->pegawai->idKomp)->where('status', 'SVP')->first();
	}
	return $nik;
}

//cara panggil nik LBA
function get_nik_lba()
{
	$nik =  env('LBA_NIK', '2145784');
	return $nik;
}

if (!function_exists("countPerencanaan")) {
	function countPerencanaan($str)
	{
		$auth            = auth()->user();
		$query = new Perencanaanmodel();
		$query = $query->whereNull('deleted_at');
		$query = $query->when($str, function ($query) use ($str, $auth) {
			if ($str == "1") {
				if (roleWhatNew($auth->roles_id) == 'user') {
					if (cek_vp($auth->grade) == 'USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->whereIn('status', array('1', '3'));
						});
					} else if (cek_vp($auth->grade) == 'VP USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->whereIn('status', array('5', '2'));
						});
					} else if (cek_vp($auth->grade) == 'SVP USER') {
						return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->whereIn('status', array('7', '4'))->whereHas('pegawai', function ($q) use ($auth) {
								return $q->where(function ($qo) use ($auth) {
									$qo->where('superiorNik', $auth->nik)
										->orwhere('idKomp', $auth->pegawai->idKomp);
								})->where('grade', gradeManager());
							});
						});
					}
				} else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
					return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->whereIn('status', array('6'));
					});
				} else if (roleWhatNew($auth->roles_id) == 'bpo') {
					return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->whereIn('status', array('1', '3'));
					});
				}
			} else if ($str == "2") {
				if (roleWhatNew($auth->roles_id) == 'user') {
					if (cek_vp($auth->grade) == 'USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->whereIn('status', array('2', '4', '5', '6', '7'));
						});
					} else if (cek_vp($auth->grade) == 'VP USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->whereIn('status', array('4', '5', '6'));
						});
					} else if (cek_vp($auth->grade) == 'SVP USER') {
						return $query->WhereHas('perencanaan_approval', function ($q) use ($auth) {
							return $q->whereIn('status', array('5', '6'))->where('created_by', $auth->nik);
						});
					}
				} else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
					return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->whereIn('status', array('0'));
					});
				} else if (roleWhatNew($auth->roles_id) == 'bpo') {
					return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->whereIn('status', array('2', '4', '5', '6'));
					});
				}
			} else if ($str == "3") {
				if (roleWhatNew($auth->roles_id) == 'user') {
					if (cek_vp($auth->grade) == 'USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->where('is_done', 1);
						});
					} else if (cek_vp($auth->grade) == 'VP USER') {
						return $query->where('unit_id', $auth->pegawai->unit_id)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
							return $q->where('is_done', 1);
						});
					} else if (cek_vp($auth->grade) == 'SVP USER') {
						return $query->WhereHas('perencanaan_approval', function ($q) use ($auth) {
							return $q->where('is_done', 1)->where('created_by', $auth->nik);
						});
					}
				} else if (roleWhatNew($auth->roles_id) == 'admin-ti') {
					return $query->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->where('is_done', 1);
					});
				} else if (roleWhatNew($auth->roles_id) == 'bpo') {
					return $query->where('unit_id', $auth->pegawai->unit_id)->where('created_by', $auth->nik)->WhereHas('perencanaan_approval_max', function ($q) use ($auth) {
						return $q->where('is_done', 1);
					});
				}
			}
		});
		$query = $query->orderBy('created_at', 'desc');
		// $query = $query->get();
		$totalFiltered = $query->count();
		return $totalFiltered;
	}
}
if (!function_exists('typeaplikasi')) {
	function typeaplikasi($id = '')
	{
		$type = array(
			'1' => 'Aplikasi Web',
			'2' => 'Aplikasi Mobile',
			'3' => 'Aplikasi Web dan Mobile',
		);
		if (isNullOrEmptyString($id)) {
			return $type;
		} else {
			if (is_numeric($id) && isset($type[$id])) {
				return $type[$id];
			}
		}

		return $type;
	}
}

if (!function_exists('jenisajuan')) {
	function jenisajuan($id = '')
	{
		$type = array(
			'1' => 'Aplikasi Baru',
			'2' => 'Pengembangan Aplikasi Existing',
		);
		if (isNullOrEmptyString($id)) {
			return $type;
		} else {
			if (is_numeric($id) && isset($type[$id])) {
				return $type[$id];
			}
		}

		return $type;
	}
}
function Login_URL()
{
	$link =  env('login_link', 'prod');
	if ($link == 'dev') {
		$base_url_dev = 'https://sso.petrokimia-gresik.net/dev/api/User/Login';
		return $base_url_dev;
	} else {
		$base_url_prod = 'https://sso.petrokimia-gresik.net/api/User/Login';
		return $base_url_prod;
	}
}
function generate_nomor($unit, $id)
{
	$i = 1;
	$sub = 0;
	$currentYear = date("Y");

	$perencanaan = DB::table('formulir_perencanaan')
		->whereNull('deleted_at')
		// ->whereRaw("date_part('year', created_at::date) = ".$currentYear."")
		->where('unit_id', $unit)
		->whereNotNull('nomor')
		->selectRaw("date_part('year', created_at::date) tahun,num")
		->orderBy(DB::raw('num::int'), 'desc')
		->first();
	// dd($perencanaan);
	if ($perencanaan) {
		if ($perencanaan->tahun == $currentYear) {
			$tam = sprintf("%04d", $perencanaan->num + 1);
		} else {
			$tam = sprintf("%04d", $sub + 1);
		}
	} else {
		$tam = sprintf("%04d", $sub + 1);
	}
	// dd($tam);
	DB::table('formulir_perencanaan')->where('id', $id)->update(array('num' => $tam));
	// dd($tam.'/'.$unit.'/SIMP'.'/'.$currentYear);
	$nomor = $tam . '/' . $unit . '/SIMP' . '/' . $currentYear;
	return $nomor;
}
