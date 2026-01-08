<?php

namespace App\Http\Controllers;

use App\Models\Oferta;
use App\Models\Interesse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteresseController extends Controller
{
    public function store(Request $request, Oferta $oferta){
        $data = $request->validate([
            'qtde_desejada'=>'required|integer|min:1',
            'telefone'=>'nullable'
        ]);
        if($data['qtde_desejada'] > $oferta->qtde_disponivel){
            return back()->withErrors(['qtde_desejada'=>'Quantidade maior que a disponível']);
        }
        $user = Auth::user();
        $interesse = Interesse::create([
            'oferta_id'=>$oferta->id,
            'users_id'=>$user->id,
            'qtde_desejada'=>$data['qtde_desejada'],
            'telefone'=>$data.get('telefone')
            //'status'=>'pendente_recibo'
        ]);
        // subtrai do total disponível
        $oferta->qtde_disponivel -= $data['qtde_desejada'];
        /*if($oferta->qtde_disponivel == 0){
            $oferta->status_id = \App\Models\Status::where('name','Esgotado')->first()->id;
        }*/
        $oferta->save();
        // TODO: e-mail para administradores e ofertante
        return redirect()->route('recibos.interesses',$interesse)->with('success','Interesse registrado. Emita o recibo.');
    }

    public function receipt(Interest $interesse){
        // view para emissão do recibo (PDF)
        return view('recibos.interesses', compact('interessses'));
    }

    public function issueReceipt(Request $request, Interest $interesse){
        // Gera PDF usando DOMPDF (stub)
        // $pdf = PDF::loadView('pdf.receipt', ['interest'=>$interesse]);
        // $path = 'receipts/'.uniqid().'.pdf';
        // Storage::disk('public')->put($path, $pdf->output());
        // \App\Models\Receipt::create(['interest_id'=>$interesse->id,'tipo'=>'retirada','pdf_path'=>$path]);
      //  $interesse->status = 'confirmado';
        $interesse->receipt_issued_at = now();
        $interesse->confirmed_at = now();
        $interesse->save();
        return redirect()->route('interesse.index')->with('success','Recibo emitido com sucesso');
    }
}
