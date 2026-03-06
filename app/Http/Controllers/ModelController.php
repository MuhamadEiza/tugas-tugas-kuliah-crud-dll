<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App;
use App\Models\Laptop;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\DetilLaptop;
use App\Models\DetilPenjualan;
use App\Models\Retur;




class ModelController extends Controller
{
	public function lap1()
	{
		$data_lap1 = DB::select("
        SELECT 
            p.id_penjualan,
            p.id_pelanggan,
            dp.serial_number,
            l.merek,
            p.total_harga,
            p.tanggal
        FROM table_penjualan p
        JOIN table_detilpenjualan dp 
            ON dp.id_penjualan = p.id_penjualan
        JOIN table_detillaptop dl
            ON dl.serial_number = dp.serial_number
        JOIN table_laptop l
            ON l.id_laptop = dl.id_laptop
        ORDER BY p.tanggal DESC
    ");

		return view('lap1', compact('data_lap1'));
	}

	public function lap2()
	{
		$data_lap2 = DB::select("
        SELECT 
            r.id_retur,
            r.id_penjualan,
            r.id_pelanggan,
            r.serial_number,
            r.alasan_retur,
            r.tanggal
        FROM table_retur r
        ORDER BY r.tanggal DESC
    ");

		return view('lap2', compact('data_lap2'));
	}

	public function lap3()
	{
		$data_lap3 = DB::select("
        SELECT 
            p.id_penjualan,
            p.id_pelanggan,
            SUM(dp.harga_jual) AS total_harga,
            p.tanggal
        FROM table_penjualan p
        JOIN table_detilpenjualan dp
            ON dp.id_penjualan = p.id_penjualan
        GROUP BY 
            p.id_penjualan,
            p.id_pelanggan,
            p.tanggal
        ORDER BY total_harga DESC
		LIMIT 3
    ");

		return view('lap3', compact('data_lap3'));
	}
	public function lap4()
	{
		$data_lap4 = DB::select("
        SELECT 
            l.merek,
            COUNT(dp.serial_number) AS stok_terjual,
            SUM(l.harga) AS total_harga
        FROM table_detilpenjualan dp
        JOIN table_detillaptop dl
            ON dl.serial_number = dp.serial_number
        JOIN table_laptop l
            ON l.id_laptop = dl.id_laptop
        GROUP BY l.merek
        ORDER BY stok_terjual DESC
    ");

		return view('lap4', compact('data_lap4'));
	}



	public function lap5()
	{
		$data_lap5 = DB::select("
        SELECT 
            DATE(p.tanggal) AS tanggal,
            COUNT(DISTINCT p.id_penjualan) AS total_transaksi,
            SUM(p.total_harga) AS total_penjualan
        FROM table_penjualan p
        GROUP BY DATE(p.tanggal)
        ORDER BY tanggal DESC
    ");

		return view('lap5', compact('data_lap5'));
	}



	public function welcome()
	{
		return view('welcome');
	}

	public function home()
	{
		return view('home');
	}

	public function laptop($locale = 'id')
	{
		App::setLocale($locale);
		$data_laptop = Laptop::all();
		return view('laptop', compact('data_laptop', 'locale'));
	}

	public function createlaptop($locale = 'id')
	{
		App::setLocale($locale);
		return view('createlaptop', ["locale" => $locale]);
	}

	public function savelaptop(Request $req)
	{
		App::setLocale($req->locale);
		$this->validate($req, [
			'id_laptop' => 'required|string',
			'merek' => 'required|string',
			'model' => 'required|string',
			'harga' => 'required|string',
			'stok' => 'required|gt:0'
		]);
		$laptop = new Laptop;
		$laptop->id_laptop = $req->id_laptop;
		$laptop->merek = $req->merek;
		$laptop->model = $req->model;
		$laptop->harga = $req->harga;
		$laptop->stok = $req->stok;
		$laptop->save();
		return redirect('/laptop')->with('pesan', 'Data laptop berhasil disimpan');
	}

	public function dellaptop($id)
	{
		$laptop = Laptop::findOrFail($id);
		$laptop->delete();

		return redirect('/laptop')->with('pesan', 'Data laptop berhasil dihapus');
	}

	public function editlaptop($id)
	{
		$laptop = Laptop::findOrFail($id);
		return view('editlaptop', compact('laptop'));
	}


	public function updatelaptop(Request $req, $id)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_laptop' => 'required|string',
			'merek' => 'required|string',
			'model' => 'required|string',
			'harga' => 'required|string',
			'stok' => 'required|gt:0'
		]);

		$laptop = Laptop::find($id);

		$laptop->id_laptop = $req->id_laptop;
		$laptop->merek = $req->merek;
		$laptop->model = $req->model;
		$laptop->harga = $req->harga;
		$laptop->stok = $req->stok;
		$laptop->save();

		return redirect('/laptop')->with('pesan', 'Data laptop berhasil diubah');
	}

	///////////////////////////////////////////////////////////////////////////////////////////////////

	public function detillaptop($locale = 'id')
	{
		App::setLocale($locale);

		$data_detillaptop = DetilLaptop::all();

		return view('detillaptop', compact('data_detillaptop', 'locale'));
	}

	public function createdetillaptop($locale = 'id')
	{
		App::setLocale($locale);

		$laptop = Laptop::all();

		return view('createdetillaptop', compact('locale', 'laptop'));
	}


	public function savedetillaptop(Request $req)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_laptop' => 'required|string',
			'serial_number' => 'required|string|unique:table_detillaptop,serial_number'
		]);

		DetilLaptop::create([
			'id_laptop' => $req->id_laptop,
			'serial_number' => $req->serial_number,
		]);

		return redirect('/detillaptop')
			->with('pesan', 'Data detil laptop berhasil disimpan');
	}

	public function deldetillaptop($id)
	{
		DetilLaptop::findOrFail($id)->delete();

		return redirect('/detillaptop')
			->with('pesan', 'Data berhasil dihapus');
	}

	public function editdetillaptop($id)
	{
		$detil = DetilLaptop::findOrFail($id);
		$laptop = Laptop::all();

		return view('editdetillaptop', compact('detil', 'laptop'));
	}


	public function updatedetillaptop(Request $req, $id)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_laptop' => 'required|string',
			'serial_number' => 'required|string'
		]);

		$detil = DetilLaptop::findOrFail($id);
		$detil->update([
			'id_laptop' => $req->id_laptop,
			'serial_number' => $req->serial_number
		]);

		return redirect('/detillaptop')
			->with('pesan', 'Data detil laptop berhasil diubah');
	}

	///////////////////////////////////////////////////////////////////////////////////////////////////

	public function pelanggan($locale = 'id')
	{
		App::setLocale($locale);
		$data_pelanggan = Pelanggan::all();
		return view('pelanggan', compact('data_pelanggan', 'locale'));
	}

	public function createpelanggan($locale = 'id')
	{
		App::setLocale($locale);
		return view('createpelanggan', ["locale" => $locale]);
	}

	public function savepelanggan(Request $req)
	{
		App::setLocale($req->locale);
		$this->validate($req, [
			'id_pelanggan' => 'required|string',
			'nama' => 'required|string',
			'telepon' => 'required|string',
			'alamat' => 'required|string',
		]);
		$pelanggan = new Pelanggan;
		$pelanggan->id_pelanggan = $req->id_pelanggan;
		$pelanggan->nama = $req->nama;
		$pelanggan->telepon = $req->telepon;
		$pelanggan->alamat = $req->alamat;
		$pelanggan->save();
		return redirect('/pelanggan')->with('pesan', 'Data pelanggan berhasil disimpan');
	}

	public function delpelanggan($id)
	{
		$pelanggan = Pelanggan::find($id);
		$pelanggan->delete();
		return redirect('/pelanggan')->with('pesan', 'Data pelanggan berhasil dihapus');
	}
	public function editpelanggan($id)
	{
		$pelanggan = Pelanggan::find($id);
		return view('editpelanggan', compact('pelanggan'));
	}

	public function updatepelanggan(Request $req, $id)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_pelanggan' => 'required|string',
			'nama' => 'required|string',
			'telepon' => 'required|string',
			'alamat' => 'required|string',
		]);

		$pelanggan = Pelanggan::find($id);
		$pelanggan->id_pelanggan = $req->id_pelanggan;
		$pelanggan->nama = $req->nama;
		$pelanggan->telepon = $req->telepon;
		$pelanggan->alamat = $req->alamat;
		$pelanggan->save();

		return redirect('/pelanggan')->with('pesan', 'Data pelanggan berhasil diubah');
	}

	///////////////////////////////////////////////////////////////////////////////////////////////////

	public function penjualan($locale = 'id')
	{
		App::setLocale($locale);
		$data_penjualan = Penjualan::all();
		return view('penjualan', compact('data_penjualan', 'locale'));
	}

	public function createpenjualan($locale = 'id')
	{
		App::setLocale($locale);


		$pelanggan = Pelanggan::all();

		return view('createpenjualan', [
			"locale" => $locale,
			"pelanggan" => $pelanggan
		]);
	}



	public function savepenjualan(Request $req)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_penjualan' => 'required|string',
			'id_pelanggan' => 'required|string',
			'total_harga' => 'nullable|numeric',
			'tanggal' => 'required|date',
		]);

		$penjualan = new Penjualan;
		$penjualan->id_penjualan = $req->id_penjualan;
		$penjualan->id_pelanggan = $req->id_pelanggan;
		$penjualan->total_harga = 0;
		$penjualan->tanggal = $req->tanggal;

		$penjualan->save();

		return redirect('/penjualan')->with('pesan', 'Data penjualan berhasil ditambahkan');
	}

	public function delpenjualan($id)
	{
		$penjualan = Penjualan::find($id);
		$penjualan->delete();
		return redirect('/penjualan')->with('pesan', 'Data penjualan berhasil dihapus');
	}

	public function editpenjualan($id, $locale = 'id')
	{
		App::setLocale($locale);

		$penjualan = Penjualan::findOrFail($id);
		$pelanggan = Pelanggan::all();

		return view('editpenjualan', compact('penjualan', 'pelanggan'));
	}


	public function updatepenjualan(Request $req, $id)
	{
		$this->validate($req, [
			'id_penjualan' => 'required|string',
			'id_pelanggan' => 'required|string',
			'total_harga' => 'required|numeric',
			'tanggal' => 'required|date'
		]);

		$penjualan = Penjualan::findOrFail($id);

		$penjualan->id_penjualan = $req->id_penjualan;
		$penjualan->id_pelanggan = $req->id_pelanggan;
		$penjualan->total_harga = $req->total_harga;
		$penjualan->tanggal = $req->tanggal;
		$penjualan->save();

		return redirect('/penjualan')->with('pesan', 'Data penjualan berhasil diubah');
	}


	///////////////////////////////////////////////////////////////////////////////////////////////////

	public function detilpenjualan($locale = 'id')
	{
		App::setLocale($locale);
		$detil_penjualan = DetilPenjualan::all();
		return view('detilpenjualan', compact('detil_penjualan', 'locale'));
	}

	public function createdetilpenjualan($locale = 'id')
	{
		App::setLocale($locale);

		$detillaptops = DetilLaptop::all();
		$penjualans = Penjualan::all();

		return view('createdetilpenjualan', compact('locale', 'detillaptops', 'penjualans'));
	}


	public function savedetilpenjualan(Request $req)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_detil' => 'required|string',
			'id_penjualan' => 'required|string',
			'serial_number' => 'required|string',
			'harga_jual' => 'required|numeric'
		]);


		$cekSN = DetilPenjualan::where('serial_number', $req->serial_number)->first();
		if ($cekSN) {
			return redirect()->back()->withErrors([
				'serial_number' => 'Serial number ini sudah pernah digunakan pada penjualan lain!'
			])->withInput();
		}


		$detilLaptop = DetilLaptop::where('serial_number', $req->serial_number)->first();
		if (!$detilLaptop) {
			return redirect()->back()->withErrors([
				'serial_number' => 'Serial number tidak ditemukan di stok detil laptop!'
			])->withInput();
		}


		$laptop = Laptop::where('id_laptop', $detilLaptop->id_laptop)->first();
		if (!$laptop) {
			return redirect()->back()->withErrors([
				'serial_number' => 'Laptop tidak ditemukan!'
			])->withInput();
		}


		DetilPenjualan::create([
			'id_detil' => $req->id_detil,
			'id_penjualan' => $req->id_penjualan,
			'serial_number' => $req->serial_number,
			'harga_jual' => $req->harga_jual,
		]);

		$total = DetilPenjualan::where('id_penjualan', $req->id_penjualan)
			->sum('harga_jual');

		Penjualan::where('id_penjualan', $req->id_penjualan)
			->update(['total_harga' => $total]);
		$laptop->stok -= 1;
		$laptop->save();

		return redirect('/detilpenjualan')->with('pesan', 'Berhasil menambah detil penjualan.');
	}




	public function deldetilpenjualan($id_detil)
	{

		$detail = DetilPenjualan::where('id_detil', $id_detil)->first();

		if (!$detail) {
			return back()->with('pesan', 'Data tidak ada');
		}


		$sn = $detail->serial_number;

		$detilLaptop = DetilLaptop::where('serial_number', $sn)->first();

		if (!$detilLaptop) {

			$detilLaptop = new DetilLaptop;
			$detilLaptop->id_laptop = $detail->laptop->id_laptop;
			$detilLaptop->serial_number = $sn;
			$detilLaptop->save();
		}


		$laptop = Laptop::where('id_laptop', $detilLaptop->id_laptop)->first();
		if ($laptop) {
			$laptop->stok += 1;
			$laptop->save();
		}


		$detail->delete();
		$total = DetilPenjualan::where('id_penjualan', $detail->id_penjualan)
			->sum('harga_jual');

		Penjualan::where('id_penjualan', $detail->id_penjualan)
			->update(['total_harga' => $total]);

		return redirect('/detilpenjualan')->with('pesan', 'Data berhasil dihapus');
	}

	public function editdetilpenjualan($id_detil)
	{
		$detil = DetilPenjualan::where('id_detil', $id_detil)->first();

		if (!$detil) {
			return back()->with('pesan', 'Data tidak ditemukan');
		}

		$detillaptops = DetilLaptop::all();
		$penjualans = Penjualan::all();

		return view('editdetilpenjualan', compact(
			'detil',
			'detillaptops',
			'penjualans'
		));
	}



	public function updatedetilpenjualan(Request $req, $id)
	{
		App::setLocale($req->locale ?? 'id');

		$this->validate($req, [
			'id_detil' => 'required|string',
			'id_penjualan' => 'required|string',
			'serial_number' => 'required|string',
			'harga_jual' => 'required|numeric'
		]);

		$detilpenjualan = DetilPenjualan::findOrFail($id);
		$detilpenjualan->id_detil = $req->id_detil;
		$detilpenjualan->id_penjualan = $req->id_penjualan;
		$detilpenjualan->serial_number = $req->serial_number;
		$detilpenjualan->harga_jual = $req->harga_jual;
		$detilpenjualan->save();
		$total = DetilPenjualan::where('id_penjualan', $req->id_penjualan)
			->sum('harga_jual');

		Penjualan::where('id_penjualan', $req->id_penjualan)
			->update(['total_harga' => $total]);


		return redirect('/detilpenjualan')->with('pesan', 'Data detil penjualan berhasil diubah');
	}


	///////////////////////////////////////////////////////////////////////////////////////////////////

	public function retur($locale = 'id')
	{
		App::setLocale($locale);
		$retur = Retur::all();
		return view('retur', compact('retur', 'locale'));
	}

	public function createretur($locale = 'id')
	{
		App::setLocale($locale);

		$penjualans = Penjualan::all();
		$detilpenjualans = DetilPenjualan::all();

		return view('createretur', [
			"locale" => $locale,
			"penjualans" => $penjualans,
			"detilpenjualans" => $detilpenjualans
		]);
	}



	public function saveretur(Request $req)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_retur' => 'required|string|unique:table_retur,id_retur',
			'id_penjualan' => 'required|string',
			'id_pelanggan' => 'required|string',
			'serial_number' => 'required|string',
			'alasan_retur' => 'required|string',
			'tanggal' => 'required|date'
		]);

		$detilPenjualan = DetilPenjualan::where('serial_number', $req->serial_number)->first();
		if (!$detilPenjualan) {
			return back()->with('pesan', 'Serial number ini belum pernah dijual. Tidak bisa retur.');
		}

		$detilLaptop = DetilLaptop::where('serial_number', $req->serial_number)->first();

		$laptop = Laptop::where('id_laptop', $detilLaptop->id_laptop)->first();
		$laptop->stok += 1;
		$laptop->save();

		Retur::create([
			'id_retur' => $req->id_retur,
			'id_penjualan' => $req->id_penjualan,
			'id_pelanggan' => $req->id_pelanggan,
			'serial_number' => $req->serial_number,
			'alasan_retur' => $req->alasan_retur,
			'tanggal' => $req->tanggal
		]);

		return redirect('/retur')->with('pesan', 'Data retur berhasil ditambahkan');
	}

	public function delretur($id)
	{
		$retur = Retur::find($id);
		$retur->delete();

		return redirect('/retur')->with('pesan', 'Data retur berhasil dihapus');
	}

	public function editretur($id, $locale = 'id')
	{
		App::setLocale($locale);

		$retur = Retur::findOrFail($id);
		$penjualans = Penjualan::all();
		$detilpenjualans = DetilPenjualan::all();

		return view('editretur', compact(
			'retur',
			'penjualans',
			'detilpenjualans',
			'locale'
		));
	}


	public function updateretur(Request $req, $id)
	{
		App::setLocale($req->locale);

		$this->validate($req, [
			'id_retur' => 'required|string',
			'id_penjualan' => 'required|string',
			'serial_number' => 'required|string',
			'alasan_retur' => 'required|string',
			'tanggal' => 'required|date'
		]);

		$penjualan = DB::table('table_penjualan')
			->where('id_penjualan', $req->id_penjualan)
			->first();

		if (!$penjualan) {
			return back()->with('pesan', 'ID penjualan tidak ditemukan');
		}

		$retur = Retur::find($id);
		$retur->id_retur = $req->id_retur;
		$retur->id_penjualan = $req->id_penjualan;
		$retur->id_pelanggan = $penjualan->id_pelanggan;
		$retur->serial_number = $req->serial_number;
		$retur->alasan_retur = $req->alasan_retur;
		$retur->tanggal = $req->tanggal;
		$retur->save();

		return redirect('/retur')->with('pesan', 'Data retur berhasil diubah');
	}


}
