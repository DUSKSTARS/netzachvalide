<?php

namespace App\Http\Controllers;

use App\Models\DgiFacture;
use App\Models\Member;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;


class PenjualanController extends Controller
{
    public function index()
    {
        return view('penjualan.index');
    }

    public function data()
    {
        $penjualan = Penjualan::with('member')->orderBy('id_penjualan', 'desc')->get();

        return datatables()
            ->of($penjualan)
            ->addIndexColumn()
            ->addColumn('total_item', function ($penjualan) {
                return format_uang($penjualan->total_item);
            })
            ->addColumn('total_harga', function ($penjualan) {
                return format_uang($penjualan->total_harga).' X0F';
            })
            ->addColumn('bayar', function ($penjualan) {
                return format_uang($penjualan->bayar).' X0F';
            })
            ->addColumn('tanggal', function ($penjualan) {
                return tanggal_indonesia($penjualan->created_at, false);
            })
            ->addColumn('kode_member', function ($penjualan) {
                $member = $penjualan->member->kode_member ?? '';
                return '<span class="label label-success">'. $member .'</spa>';
            })
            ->editColumn('diskon', function ($penjualan) {
                return $penjualan->diskon . '%';
            })
            ->editColumn('kasir', function ($penjualan) {
                return $penjualan->user->name ?? '';
            })
            ->addColumn('aksi', function ($penjualan) {
                return '
                <div class="btn-group">
                    <button onclick="showDetail(`'. route('penjualan.show', $penjualan->id_penjualan) .'`)" class="btn btn-xs btn-primary btn-flat"><i class="fa fa-eye"></i></button>
                    <button onclick="deleteData(`'. route('penjualan.destroy', $penjualan->id_penjualan) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi', 'kode_member'])
            ->make(true);
    }

    public function create()
    {
        $penjualan = new Penjualan();
        $penjualan->id_member = null;
        $penjualan->total_item = 0;
        $penjualan->total_harga = 0;
        $penjualan->diskon = 0;
        $penjualan->bayar = 0;
        $penjualan->diterima = 0;
        $penjualan->id_user = auth()->id();
        $penjualan->save();

        session(['id_penjualan' => $penjualan->id_penjualan]);
        return redirect()->route('transaksi.index');
    }

    public function store(Request $request)
    {
        $penjualan = Penjualan::findOrFail($request->id_penjualan);
        $penjualan->id_member = $request->id_member;
        $penjualan->total_item = $request->total_item;
        $penjualan->total_harga = $request->total;
        $penjualan->diskon = $request->diskon;
        $penjualan->bayar = $request->bayar;
        $penjualan->diterima = $request->diterima;

        $detail = PenjualanDetail::where('id_penjualan', $penjualan->id_penjualan)->get();

        foreach ($detail as $item) {
            $product = Produk::where('id_produk',$item->id_produk)->first();
            if ($product->stok >= $item->jumlah) {
                $item->diskon = $request->diskon;
                $item->update();

                $produk = Produk::find($item->id_produk);
                $produk->stok -= $item->jumlah;
                $produk->update();
            }else {
                return back()->with('error','Opération Impossible ! Quantité insuffisante');
            }
        }
        $penjualan->update();

        return redirect()->route('transaksi.selesai');
    }

    // pour afficher dans une vue les information pour la facture 
    public function facturesNonNormalisees()
    {
        $penjualans = Penjualan::with('member')
            //->where('sisa_hutang', 0)
            ->where('facture_normaliser', 0)
            //->whereNotNull('id_member')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penjualan.factures_non_normalisees', compact('penjualans'));
    }

    // fonction pour mettre la valeur bool du champ facturesNonNormalisees a jour
    public function updateFactureNormalisee($id)
    {
        // Trouver la vente par son ID
        $penjualan = Penjualan::find($id);

        if ($penjualan) {
            // Mettre à jour le champ facture_normaliser à 1
            $penjualan->facture_normaliser = 1;
            $penjualan->save();

            // Retourner une réponse JSON
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Facture non trouvée.']);
        }
    }

    public function show($id)
    {
        $detail = PenjualanDetail::with('produk')->where('id_penjualan', $id)->get();

        return datatables()
            ->of($detail)
            ->addIndexColumn()
            ->addColumn('kode_produk', function ($detail) {
                return '<span class="label label-success">'. $detail->produk->kode_produk .'</span>';
            })
            ->addColumn('nama_produk', function ($detail) {
                return $detail->produk->nama_produk;
            })
            ->addColumn('harga_jual', function ($detail) {
                return format_uang($detail->harga_jual).' X0F';
            })
            ->addColumn('jumlah', function ($detail) {
                return format_uang($detail->jumlah);
            })
            ->addColumn('subtotal', function ($detail) {
                return format_uang($detail->subtotal).' X0F';
            })
            ->rawColumns(['kode_produk'])
            ->make(true);
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::find($id);
        $detail    = PenjualanDetail::where('id_penjualan', $penjualan->id_penjualan)->get();
        foreach ($detail as $item) {
            $produk = Produk::find($item->id_produk);
            if ($produk) {
                $produk->stok += $item->jumlah;
                $produk->update();
            }

            $item->delete();
        }

        $penjualan->delete();

        return response(null, 204);
    }

    public function selesai()
    {
        // On stocke l'id_penjualan dans la session pour qu'il soit disponible plus tard

        $setting = Setting::first();
        return view('penjualan.selesai', compact('setting'));
    }

    public function notaKecil()
    {
        $setting = Setting::first();
        $penjualan = Penjualan::find(session('id_penjualan'));
        // dd($penjualan);
        if (! $penjualan) {
            abort(404);
        }
        $detail = PenjualanDetail::with('produk')
            ->where('id_penjualan', session('id_penjualan'))
            ->get();

        return view('penjualan.nota_kecil', compact('setting', 'penjualan', 'detail'));
    }

    public function notaBesar()
    {
        $setting = Setting::first();
        $penjualan = Penjualan::find(session('id_penjualan'));
        if (! $penjualan) {
            abort(404);
        }
        $detail = PenjualanDetail::with('produk')
            ->where('id_penjualan', session('id_penjualan'))
            ->get();

        $pdf = PDF::loadView('penjualan.nota_besar', compact('setting', 'penjualan', 'detail'));
        $pdf->setPaper(0,0,609,440, 'potrait');
        return $pdf->stream('Transaction-'. date('Y-m-d-his') .'.pdf');
    }
    

    // Pour afficher la facture en retrouvant l'id dans les details de la vente 
    
    // public function showNotaKecil($id_penjualan)
    // {
    //     $setting = Setting::first();
    
    //     // Récupérer la vente par son ID passé en paramètre
    //     $penjualan = Penjualan::find($id_penjualan);
        
    //     if (! $penjualan) {
    //         abort(404);
    //     }
        
    //     $detail = PenjualanDetail::with('produk')
    //         ->where('id_penjualan', $id_penjualan)
    //         ->get();
    
    //     return view('penjualan.nota_kecil', compact('setting', 'penjualan', 'detail'));
    // }


    // public function dgiFacture(Request $request)
    // {
    //     $setting = Setting::first();
    //     $token = $setting->dgi_token;

    //     $url = "https://developper.impots.bj/sygmef-emcf/api/invoice";

    //     $response = Http::withToken($token)->get($url);
    //     $checking = $response->json();
        

    //     if ($checking['status']) {
    //         $penjualan = Penjualan::find(session('id_penjualan'));

    //         if (! $penjualan) {
    //             abort(404);
    //         }
    //         $detail = PenjualanDetail::with('produk')
    //             ->where('id_penjualan', session('id_penjualan'))
    //             ->get();

    //         $finalOrder = [];

    //         foreach ($detail as $key => $item) {
    //             $finalOrder[] = [
    //                 'name' => $item->produk->nama_produk,
    //                 'price' => $item->produk->harga_jual,
    //                 'quantity' => $item->jumlah,
    //                 'taxGroup' => $item->produk->taxe,
    //             ];
    //         }

    //         $data = Penjualan::where('id_penjualan', session('id_penjualan'))->first();
    //         $customer = Member::where('id_member',$data->id_member)->first();
    //         $operator = User::where('id',$data->id_user)->first();

    //         // données de facture à envoyer
    //         $invoiceData = [
    //             'ifu' => $checking['ifu'],
    //             'type' => 'FV',
    //             'items' => $finalOrder,

    //             'client' => [
    //                 'contact' => $customer->telepon ?? '',
    //                 'ifu' => '',
    //                 'name' => $customer->nama ?? 'Client Passager',
    //                 'address' => $customer->alamat ?? '',
    //             ],
    //             'operator' => [
    //                 'id' => '',
    //                 'name' => $operator->name,
    //             ],
    //             'payment' => [
    //                 [
    //                     'name' => 'ESPECES',
    //                     'amount' => $data->total_harga,
    //                 ],
    //             ],
    //         ];

    //         // Appel à l'API de la DGI pour effectuer la demande de facture

    //         $response = Http::withToken($token)->post($url, $invoiceData);
            
    //         $total = $response['total'];
    //         $tva = $response['vab'];
            

    //         if ($response) {
    //             $uid = $response['uid'];
    //             $url_api = $url . '/' . $uid . '/confirm';
    //             $response = Http::withToken($token)->put($url_api);

    //             $factureDgi = new DgiFacture();
    //             $factureDgi->nom_client = $customer->nama ?? 'Client Passager';
    //             $factureDgi->numero_client = $customer->telepon ?? '';
    //             $factureDgi->operator = $operator->name;
    //             $factureDgi->total = $total;
    //             $factureDgi->tva = $tva;
    //             $factureDgi->totalHt = $total - $tva;
    //             $factureDgi->code_MeCeF_DGI = $response['codeMECeFDGI'];
    //             $factureDgi->nim = $response['nim'];
    //             $factureDgi->counters = $response['counters'];
    //             $factureDgi->date_time = $response['dateTime'];
    //             $factureDgi->qr_code = $response['qrCode'];
    //             $factureDgi->type_facture = "FV";

    //             $factureDgi->save();

    //             $request->session()->put('id_dgi_facture',$factureDgi->id);

    //             // Enregistrement des détails de la facture dans la table DetailFacture
    //             foreach ($finalOrder as $item) {
    //                 DB::table('dgi_facture_details')->insert([
    //                     'dgi_facture_id' => $factureDgi->id,
    //                     'nom_produit' => $item['name'],
    //                     'quantity' => $item['quantity'],
    //                     'price' => $item['price'],
    //                     'total' => $item['quantity'] * $item['price'],
    //                 ]);
    //             }

    //             return redirect()->route('dgi.facture.info');

    //         }
    //         abort(404);
    //     }
    //     abort(404);
    // }












    // code de session secondaire sans blocage de ssl
    public function dgiFacture(Request $request)
    {
        $setting = Setting::first();
        $token = $setting->dgi_token;
        $baseUrl = "https://developper.impots.bj/sygmef-emcf/api/invoice";

        // // Récupération de l'UID et de la vente
        $uid = $request->session()->get('uid_dgi');
        $idPenjualan = $request->session()->get('id_penjualan');

        if (!$uid || !$idPenjualan) {
            return response()->json(['error' => 'UID ou vente introuvable.'], 404);
        }

        // Confirmation de la facture
        $confirmUrl = $baseUrl . '/' . $uid . '/confirm';
        $response = Http::withToken($token)
            ->withOptions(['verify' => false]) // Désactivation de la vérification SSL
            ->put($confirmUrl);

        dd($response->json()); // Vous pouvez inspecter la réponse ici

        if (!isset($response['codeMECeFDGI'])) {
            return response()->json(['error' => 'Erreur lors de la confirmation de la facture.'], 500);
        }

        // Enregistrement de la facture DGI
        // $penjualan = Penjualan::find($idPenjualan);
        $penjualan = Penjualan::find(session('id_penjualan'));
        
        $customer = Member::where('id_member', $penjualan->id_member)->first();
        $operator = User::where('id', $penjualan->id_user)->first();

        $factureDgi = new DgiFacture();
        $factureDgi->nom_client = $customer->nama ?? 'Client Passager';
        $factureDgi->numero_client = $customer->telepon ?? '';
        $factureDgi->operator = $operator->name;
        $factureDgi->total = $response['total'];
        $factureDgi->tva = $response['vab'];
        $factureDgi->totalHt = $response['total'] - $response['vab'];
        $factureDgi->code_MeCeF_DGI = $response['codeMECeFDGI'];
        $factureDgi->nim = $response['nim'];
        $factureDgi->counters = $response['counters'];
        $factureDgi->date_time = $response['dateTime'];
        $factureDgi->qr_code = $response['qrCode'];
        $factureDgi->type_facture = "FV";
        $factureDgi->save();

        $request->session()->forget(['uid_dgi', 'id_penjualan']); // Nettoyage de la session

        // Enregistrement des détails
        $details = PenjualanDetail::with('produk')
            ->where('id_penjualan', $idPenjualan)
            ->get();

        foreach ($details as $item) {
            DB::table('dgi_facture_details')->insert([
                'dgi_facture_id' => $factureDgi->id,
                'nom_produit' => $item->produk->nama_produk,
                'quantity' => $item->jumlah,
                'price' => $item->produk->harga_jual,
                'total' => $item->jumlah * $item->produk->harga_jual,
            ]);
        }

        // Redirection après validation de la facture avec succès
        return redirect()->route('penjualan.detail-normailse')->with('success', 'Facture validée et enregistrée.');
    }
    
// code avec ssl mais a modifier légèrement en fonction de ce qui se trouve en bas
    // public function preview()
    // {
    //     // Récupérer les paramètres de configuration
    //     $setting = Setting::first();
    //     $token = $setting->dgi_token;
    //     $url = "https://developper.impots.bj/sygmef-emcf/api/invoice";

    //     // Appel API avec le token
    //     $response = Http::withToken($token)->get($url);
    //     $checking = $response->json();

    //     if (isset($checking['status']) && $checking['status'] === true) {
    //         // Récupérer l'id de la vente depuis la session
    //         $id_penjualan = session('id_penjualan');

    //         // Charger la vente avec cet ID
    //         $penjualan = Penjualan::find($id_penjualan);

    //         if ($penjualan) {
    //             // Passer les données à la vue preview
    //             return view('dgi.facture_preview', compact('setting', 'penjualan'));
    //         } else {
    //             return redirect()->back()->withErrors('Vente introuvable.');
    //         }
    //     } else {
    //         return redirect()->back()->withErrors('Erreur lors de la vérification de l\'API.');
    //     }
    // }



    // code sans ssl 
    public function preview(Request $request)
    {
        $id_penjualan = $request->input('id_penjualan');
        session(['id_penjualan' => $id_penjualan]); // <-- Ajout ici
        $penjualan = Penjualan::find($id_penjualan);

        if (! $penjualan) {
            abort(404);
        }

        $detail = PenjualanDetail::with('produk')
            ->where('id_penjualan', $id_penjualan)
            ->get();

        $finalOrder = [];
        foreach ($detail as $item) {
            $finalOrder[] = [
                'name' => $item->produk->nama_produk,
                'price' => $item->produk->harga_jual,
                'quantity' => $item->jumlah,
                'taxGroup' => $item->produk->taxe,
                'categorie' => $item->produk->kategori->nama_kategori ?? 'Sans catégorie',
            ];
        }

        $data = $penjualan;
        $customer = Member::find($data->id_member);
        $operator = User::find($data->id_user);
        //$casiers = CasierClient::where('id_member', $penjualan->id_member)->get();


        return view('dgi.facture_preview', [
            'penjualan' => $data,
            'details' => $finalOrder,
            'customer' => $customer ?? 'Client Passager',
            'operator' => $operator,
            //'casiers' => $casiers,
            'setting' => Setting::first(),
        ]);
    }
    /*{
        $setting = Setting::first();
        $token = $setting->dgi_token;
        $url = "https://developper.impots.bj/sygmef-emcf/api/invoice";

        // ⚠️ Désactiver la vérification SSL EN LOCAL SEULEMENT
        $response = Http::withOptions([
            'verify' => false
        ])->withToken($token)->get($url);

        $checking = $response->json();
        if (isset($checking['status']) && $checking['status'] === true) {
            $id_penjualan = session('id_penjualan');
            $penjualan = Penjualan::find($id_penjualan);
            
            if ($penjualan) {
                $detail = PenjualanDetail::with('produk')
                    ->where('id_penjualan', $id_penjualan)
                    ->get();
                
                $finalOrder = [];
                foreach ($detail as $item) {
                    $finalOrder[] = [
                        'name' => $item->produk->nama_produk,
                        'price' => $item->produk->harga_jual,
                        'quantity' => $item->jumlah,
                        'taxGroup' => $item->produk->taxe,
                    ];
                }

                $data = $penjualan;
                $customer = Member::find($data->id_member);
                $operator = User::find($data->id_user);
                return view('dgi.facture_preview', [
                    'penjualan' => $data,
                    'details' => $finalOrder,
                    'customer' => $customer,
                    'operator' => $operator,
                    'setting' => Setting::first(),
                ]);
            } else {
                return redirect()->back()->withErrors('Vente introuvable.');
            }
        } else {
            return redirect()->back()->withErrors('Erreur lors de la vérification de l\'API.');
        }
    }*/

    public function confirm(Request $request)
    {
        $setting = Setting::first();
        $token = $setting->dgi_token;
        $url = "https://developper.impots.bj/sygmef-emcf/api/invoice";
    
        $penjualan = Penjualan::find(session('id_penjualan'));
        if (! $penjualan) abort(404);

        $detail = PenjualanDetail::with('produk')
            ->where('id_penjualan', session('id_penjualan'))
            ->get();

        $finalOrder = [];
        foreach ($detail as $item) {
            $finalOrder[] = [
                'name' => $item->produk->nama_produk,
                'price' => $item->produk->harga_jual,
                'quantity' => $item->jumlah,
                'taxGroup' => $item->produk->taxe,
            ];
        }
    
        $data = $penjualan;
        $customer = Member::find($data->id_member);
        $operator = User::find($data->id_user);
    
        // Appel initial à l'API DGI avec SSL désactivé
        $response = Http::withToken($token)->withoutVerifying()->get($url);
        $checking = $response->json();
    
        if (! $checking['status']) abort(404);
    
        $invoiceData = [
            'ifu' => $checking['ifu'],
            'type' => 'FV',
            'items' => $finalOrder,
            'client' => [
                'contact' => $customer->telepon ?? '',
                'ifu' => $customer->ifuclient ?? '',
                'name' => $customer->nama ?? 'Client Passager',
                'address' => $customer->alamat ?? '',
            ],
            'operator' => [
                'id' => str_pad($operator->id, 3, '0', STR_PAD_LEFT),
                'name' => $operator->name,
            ],
            'payment' => [
                [
                    'name' => 'ESPECES',
                    'amount' => $data->total_harga,
                ],
            ],
        ];
    
        // Envoi de la facture à la DGI avec SSL désactivé
        $response = Http::withToken($token)->withoutVerifying()->post($url, $invoiceData);
        if (! $response->ok()) abort(500);
    
        $uid = $response['uid'];
        $total = $response['total'];
        $tva = $response['vab'];
    
        $url_api = $url . '/' . $uid . '/confirm';
    
        // Confirmation de la facture avec SSL désactivé
        $confirmed = Http::withToken($token)->withoutVerifying()->put($url_api);
        if (! $confirmed->ok()) abort(500);
    
        // Enregistrement
        $factureDgi = new DgiFacture();
        $factureDgi->nom_client = $customer->nama ?? 'Client Passager';
        $factureDgi->id_penjualan = $penjualan->id_penjualan;
        $factureDgi->ifuclient = $customer->ifuclient ?? '';
        $factureDgi->numero_client = $customer->telepon ?? '';
        $factureDgi->operator = $operator->name;
        $factureDgi->code_vendeur = str_pad($operator->id, 3, '0', STR_PAD_LEFT);
        $factureDgi->total = $total;
        $factureDgi->tva = $tva;
        $factureDgi->totalHt = $total - $tva;
        $factureDgi->code_MeCeF_DGI = $confirmed['codeMECeFDGI'];
        $factureDgi->nim = $confirmed['nim'];
        $factureDgi->counters = $confirmed['counters'];
        $factureDgi->date_time = $confirmed['dateTime'];
        $factureDgi->qr_code = $confirmed['qrCode'];
        $factureDgi->type_facture = "FV";
        $factureDgi->uid = $uid; // <-- identifiant unique DGI

        $factureDgi->save();
    
        $request->session()->put('id_dgi_facture', $factureDgi->id);
        // ✅ Mettre à jour le champ facture_normaliser dans la table penjualan
        if ($data) {
            $data->facture_normaliser = 1;
            $data->save();
        }
        foreach ($finalOrder as $item) {
            DB::table('dgi_facture_details')->insert([
                'dgi_facture_id' => $factureDgi->id,
                'nom_produit' => $item['name'],
                'taxGroup' => $item['taxGroup'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['quantity'] * $item['price'],
            ]);
        }
        return redirect()->route('dgi.facture.info');
    }

    public function dgiFactureInfo()
    {
        return view('penjualan.detail-normailse');
    }




    // facture avoir


    public function facturesNormalisees()
    {
        // Récupérer uniquement les ventes normalisées avec un membre existant
        /*$penjualans = Penjualan::with('member')
            ->where('sisa_hutang', 0)             // uniquement les ventes réglées
            ->where('facture_normaliser', 1)      // uniquement les ventes normalisées
            ->whereHas('member')                  // seulement si le membre existe
            ->orderBy('created_at', 'desc')
            ->get();*/
        //code ajouter pour avoir les factures normalisees avec les factures DGI non encore avoir
        $penjualans = DB::table('dgi_factures')
            ->where('avoir_genere', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        $setting = Setting::first();

        foreach ($penjualans as $key => $penjualan) {
            $dgi = DgiFacture::where('id_penjualan', $penjualan->id_penjualan)
                    ->where('avoir_genere', 0)
                    ->orderBy('date_time', 'desc')
                    ->first();
        
            if ($dgi) {
                $penjualans[$key]->dgi_facture = $dgi;
            } else {
                // Supprimer la vente si aucune facture DGI originale n'existe
                $penjualans->forget($key);
            }
        }
        return view('penjualan.factures_normalisees', compact('penjualans', 'setting'));
    }

    public function genererFactureAvoir(Request $request, $id)
    {
        $setting = Setting::first();
        $token = $setting->dgi_token;

        // 🔹 Désactivation SSL ici
        $response = Http::withToken($token)->withoutVerifying()->get(env('DGI_APIFAC_TEST'));
        $checking = $response->json();

        $factureVente = DB::table('dgi_factures')
                            ->where('id_penjualan', $id)
                            ->first();
         
        if (!$factureVente) {
            return response()->json(['error' => 'La facture de vente n\'a pas été trouvée.'], 404);
        }

        $factureId = $factureVente->id;
        
        $products = DB::table('dgi_facture_details')
                        ->where('dgi_facture_id', $factureVente->id)
                        ->get();
        $operator = User::find($factureVente->code_vendeur);
        $finalMenus = [];
        
        foreach ($products as $product) {
            $finalMenus[] = [
                'dgi_facture_id' => $product->dgi_facture_id,
                'name' => $product->nom_produit,
                // 'categorie' => $product->categorie,
                'price' => (float)($product->price),
                'quantity' => $product->quantity,
                'total' => (float)($product->total),
                'taxGroup' => $product->taxGroup,
            ];
        }
        

        $invoiceData = [
            'ifu' => $checking['ifu'],
            'type' => 'FA',
            'items' => $finalMenus,
            'client' => [
                'contact' => $factureVente->numero_client,
                'ifu' => $factureVente->ifuclient, 
                'name' => $factureVente->nom_client,
                'address' => "Rue d'ananas 23",
            ],
            'operator' => [
                'id' => str_pad($operator->id, 3, '0', STR_PAD_LEFT),
                'name' => $operator->name,
            ],
            'payment' => [
                [
                    'name' => 'ESPECES',
                    'amount' => (float)($factureVente->total),
                ],
            ],
            'reference' => $factureVente->code_MeCeF_DGI,
        ];       
        
        // 🔹 Désactivation SSL ici
        $response = Http::withToken($token)->withoutVerifying()->post(env('DGI_APIFAC_TEST'), $invoiceData);
        $factureAvoir = DB::table('facture_avoir')->where('id', $factureId)->first();
        
        if ($response) {
            return view('penjualan.detail-avoir', [
                'factureAvoir' => $factureVente,
                'details' => $finalMenus,
                'response' => $response->json(),
                'confirmable' => true
            ]);
        } else {
            dd($response->status(), $response->json());
        }
    }



    public function confirmAvoir(Request $request, $uid)
    {
        // Récupération et décodage sécurisé des payloads
        $factureAvoirEncoded = $request->input('factureAvoir');
        $detailsEncoded      = $request->input('details');
        $responseEncoded     = $request->input('response');

        $factureAvoir = $factureAvoirEncoded ? json_decode(base64_decode($factureAvoirEncoded), true) : null;
        $details      = $detailsEncoded ? json_decode(base64_decode($detailsEncoded), true) : null;
        $dgiResponse  = $responseEncoded ? json_decode(base64_decode($responseEncoded), true) : null;

        if (! $factureAvoir) {
            return back()->with('error', 'Données facture introuvables.');
        }
        

        try {
            // Appeler l'API de la DGI pour confirmer la facture d'avoir
            $setting = Setting::first();
            $token = $setting->dgi_token ?? null;
            
            if (!empty($factureAvoir['uid']) || !empty($dgiResponse['uid'])) {
                $uid = $dgiResponse['uid'] ?? $factureAvoir['uid'];
                $url = env('DGI_APIFAC_TEST') . '/' . $uid . '/confirm';

                // 🔹 Désactivation SSL ici
                $apiResponse = Http::withToken($token)->withoutVerifying()->put($url);
                $confirmed = $apiResponse->json();
                
                if (!$apiResponse->ok() || !empty($confirmed['errorDesc'])) {
                    return back()->with('error', 'Erreur lors de la confirmation DGI: ' . $confirmed['errorDesc']);
                }

                $dateTime = $confirmed['dateTime'];              
                $carbonDateTime = Carbon::createFromFormat('d/m/Y H:i:s', $dateTime);
                $formattedDateTime = $carbonDateTime->toDateTimeString();

                $factureAvoirId = DB::table('facture_avoir')->insertGetId([
                    'dgi_facture_id' => $factureAvoir['id'],
                    'nom_client' => $factureAvoir['nom_client'],
                    'numero_client' => $factureAvoir['numero_client'],
                    'ifuclient' => $factureAvoir['ifuclient'],
                    'operator' => $factureAvoir['operator'],
                    'total' => $factureAvoir['total'],
                    'tva' => $factureAvoir['tva'],
                    'total_ht' => $factureAvoir['totalHt'],
                    'code_MeCeF_DGI' => $confirmed['codeMECeFDGI'],
                    'nim' => $confirmed['nim'],
                    'counters' => $confirmed['counters'],
                    'date_time' => $formattedDateTime,
                    'qr_code' => $confirmed['qrCode'],
                    'created_at' => $formattedDateTime,
                    'updated_at' => now(),
                ]);
                
                foreach ($details as $menu) {
                    DB::table('facture_avoir_details')->insert([
                        'facture_avoir_id' => $factureAvoirId,
                        'nom_produit' => $menu['name'],
                        // 'categorie' => $menu['categorie'],
                        'taxGroup' => $menu['taxGroup'],
                        'price' => $menu['price'],
                        'quantity' => $menu['quantity'],
                        'total' => $menu['total'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // dd($menu);
                $factureVente = DB::table('dgi_factures')
                                    ->where('id', $factureAvoir['id'])
                                    ->first();
                if ($factureVente) {
                    DB::table('dgi_factures')
                        ->where('id', $factureVente->id)
                        ->update(['avoir_genere' => 1]);
                } else {
                    return response()->json(['error' => 'La facture de vente correspondante n\'a pas été trouvée.'], 404);
                }

                session()->put('id_facture_avoir', $factureAvoirId);
                $casiers = session('casiers');

                return view('penjualan.detail-facture-avoir', compact(('casiers')));
            }

        } catch (Exception $e) {
            Log::error('confirmAvoir error: ' . $e->getMessage(), ['id' => $id, 'payload' => $factureAvoir]);
            return back()->with('error', 'Erreur serveur: ' . $e->getMessage());
        }   
    }


    public function confirmerFactureAvoir($id)
    {
        try {
            $factureAvoir = DB::table('facture_avoir')->where('id', $id)->first();

            if (!$factureAvoir) {
                return back()->with('error', 'Facture d’avoir introuvable.');
            }

            $originalFacture = DgiFacture::find($factureAvoir->dgi_facture_id);

            $setting = Setting::first();
            $token = $setting->dgi_token ?? '';

            $url = "https://developper.impots.bj/sygmef-emcf/api/invoice/{$originalFacture->uid}/confirm";
            // 🔹 Désactivation SSL ici
            $response = Http::withToken($token)->withoutVerifying()->put($url);

            if (!$response->ok()) {
                $error = $response->json()['errorDesc'] ?? 'Erreur inconnue lors de la confirmation DGI.';
                return back()->with('error', "Erreur DGI: " . $error);
            }

            $confirmedData = $response->json();

            DB::table('facture_avoir')->where('id', $id)->update([
                'code_MeCeF_DGI' => $confirmedData['codeMECeFDGI'] ?? $factureAvoir->code_MeCeF_DGI,
                'nim' => $confirmedData['nim'] ?? null,
                'counters' => $confirmedData['counters'] ?? null,
                'qr_code' => $confirmedData['qrCode'] ?? $factureAvoir->qr_code,
                'date_time' => now(),
                'updated_at' => now(),
            ]);

            $originalFacture->avoir_genere = true;
            $originalFacture->save();

            $id_penjualan = $originalFacture->id_penjualan;

            session(['id_dgi_facture' => $originalFacture->id]);

            return redirect()->route('dgi.facture.info');
                    
        } catch (\Exception $e) {
            return back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }


    public function dgiFactureAvoirInfo()
    {
        // Récupérer uniquement les ventes normalisées avec un membre existant
        /*$penjualans = Penjualan::with('member')
            ->where('sisa_hutang', 0)             // uniquement les ventes réglées
            ->where('facture_normaliser', 1)      // uniquement les ventes normalisées
            ->whereHas('member')                  // seulement si le membre existe
            ->orderBy('created_at', 'desc')
            ->get();*/

        //code ajouter pour avoir les factures normalisees avec les factures DGI non encore avoir
        $penjualans = DB::table('dgi_factures')
            ->where('avoir_genere', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        $setting = Setting::first();

        foreach ($penjualans as $key => $penjualan) {
            $dgi = DgiFacture::where('id_penjualan', $penjualan->id_penjualan)
                    ->where('avoir_genere', 0)
                    ->orderBy('date_time', 'desc')
                    ->first();
        
            if ($dgi) {
                $penjualans[$key]->dgi_facture = $dgi;
            } else {
                // Supprimer la vente si aucune facture DGI originale n'existe
                $penjualans->forget($key);
            }
        }
        
        return view('penjualan.factures_normalisees', compact('penjualans', 'setting'));
    }


}

