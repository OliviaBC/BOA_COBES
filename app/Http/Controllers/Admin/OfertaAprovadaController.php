<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Oferta;
//use App\Models\Status;
use Illuminate\Http\Request;

class OfertaAprovadaController extends Controller
{

    public function decidir(Request $request, Oferta $oferta) 
{
    $acao = $request->acao; // 'aprovar', 'recusar', 'detalhar'

    if ($acao == 'aprovar') {
        $oferta->update([
            'status' => 'disponivel',
            'data_expiracao' => now()->addDays(15), // Regra dos 15 dias corridos
            'justificativa_admin' => null
        ]);
        // Aqui você chamaria o Mail::to($oferta->user)->send(new OfertaAprovadaMail($oferta));
        return back()->with('success', 'Oferta publicada com sucesso!');
    }

    if ($acao == 'recusar' || $acao == 'detalhar') {
        $request->validate(['justificativa' => 'required']);
        $oferta->update([
            'status' => ($acao == 'recusar') ? 'recusado' : 'pendente',
            'justificativa_admin' => $request->justificativa
        ]);
        return back()->with('info', 'Ofertante notificado sobre a decisão.');
    }
}
   /* public function index(){
        $ofertas = Oferta::whereHas('status', function($q){ $q->where('name','Em Análise'); })->paginate(20);
        return view('admin.offers_pending', compact('offers'));
    }

    public function update(Request $request, Offer $ofertas){
        $action = $request->input('action');
        if($action === 'approve'){
            $ofertas->status_id = Status::where('name','Disponível')->first()->id;
            $ofertas->approved_at = now();
            $ofertas->expires_at = now()->addDays(15);
            $ofertas->save();
            // TODO: notificar ofertante por e-mail
        } elseif($action === 'reject'){
            $ofertas->status_id = Status::where('name','Cancelado')->first()->id;
            $ofertas->save();
            // TODO: salvar motivo e notificar ofertante
        } elseif($action === 'detail'){
            // TODO: registrar pendência e motivo
        }
        return back()->with('success','Oferta atualizada');
    }*/
}
