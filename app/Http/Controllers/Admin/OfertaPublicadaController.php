<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Oferta;
use Illuminate\Http\Request;

class OfertaPublicadaController extends Controller
{
    public function index(Request $request){
        $query = Oferta::with(['categoria', 'secretaria', 'unidade']);

        // Filtros conforme solicitado
        if($request->filled('secretaria_id')) $query->where('secretaria_id', $request->secretaria_id);
        if($request->filled('unidade_id')) $query->where('unidade_id', $request->unidade_id);
        if($request->filled('categoria_id')) $query->where('categoria_id', $request->categoria_id);
        
        // Filtro de Status (levando em conta a data se for 'expirado')
        if($request->filled('status')) {
            if($request->status == 'expirado') {
                $query->where('data_expiracao', '<', now());
            } else {
                $query->where('status', $request->status);
            }
        }

        // A ORDENAÇÃO PRIORITÁRIA:
        // 1º Ofertas que não expiraram (Disponíveis)
        // 2º Em Análise
        // 3º Data de criação mais recente
        $ofertas = $query->orderByRaw("CASE 
                            WHEN data_expiracao >= NOW() AND status = 'disponivel' THEN 1 
                            WHEN status = 'em_analise' THEN 2 
                            ELSE 3 END ASC")
                        ->orderByDesc('created_at')
                        ->paginate(20);

        // Nota: mudei 'offers' para 'ofertas' para combinar com sua variável
        return view('admin.offers_published', compact('ofertas')); 
    }
}
