<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Categoria;
use App\Models\Oferta;
use App\Models\Secretaria;
use App\Models\Unidade;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\AdminOfertaNovaMail;

class OfertasController extends Controller
{
    public function index(Request $request)
    {
        $query = Oferta::query();

        // Lógica da Busca por texto
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'LIKE', "%{$search}%")
                ->orWhere('descricao', 'LIKE', "%{$search}%");
            });
        }

        // Filtro de Categoria do menu lateral
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        // MUDANÇA AQUI: Troque get() por paginate()
        // O número 6 define quantos cards aparecem por página
        $ofertas = $query->paginate(6); 

        // Importante para a busca não sumir quando mudar de página
        $ofertas->appends($request->all());

        return view('ofertas.index', compact('ofertas'));
        }

    public function show($id)
    {
        // Busca a oferta com todos os dados relacionados para o Modal
        $oferta = Oferta::with(['unidade', 'secretaria', 'categoria'])->findOrFail($id);

        // Se o JavaScript pedir (AJAX), retornamos apenas os dados
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($oferta);
        }

        return view('ofertas.show', compact('oferta'));
    }

    public function create()
    {
        $unidades = Unidade::all();
        $secretarias = Secretaria::all();
        $categorias = Categoria::all();

        return view('ofertas.create', compact('unidades', 'secretarias', 'categorias'));
    }

    public function store(Request $request)
    {
        //dd($request->all());
        // CORREÇÃO: O seu formulário envia 'ofertante_email'
        $validated = $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'unidade_id'      => ['required', 'exists:unidades,id'],
            'secretaria_id'   => ['required', 'exists:secretarias,id'],
            'categoria_id'    => ['required', 'exists:categorias,id'],
            'descricao'       => ['nullable', 'string', 'max:5000'],
            'data_oferta'     => ['required', 'date'],
            'processo_sei'    => ['nullable', 'string', 'max:255'],
            'qtde_ofertada'   => ['required', 'integer', 'min:1'],
            'ofertante_nome'  => ['required', 'string', 'max:255'],
            'ofertante_email' => ['required', 'email', 'max:255'],
            'ofertante_telefone' => ['required', 'string', 'min:10', 'max:15'], // Nome corrigido conforme seu debug
            'valor_estimado'  => ['required', 'numeric', 'min:0'],
            'fotos'           => ['required', 'array', 'min:3', 'max:5'],
            'fotos.*'         => ['required', 'image', 'max:10096'],
        ]);

        $paths = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $paths[] = Storage::putFile('public/ofertas', $foto);
            }
        }

        $oferta = new Oferta();
        $oferta->nome            = $validated['nome'];
        $oferta->unidade_id      = $validated['unidade_id'];
        $oferta->secretaria_id   = $validated['secretaria_id'];
        $oferta->categoria_id    = $validated['categoria_id'];
        $oferta->descricao       = $validated['descricao'] ?? null;
        $oferta->data_oferta     = $validated['data_oferta'];
        $oferta->processo_sei    = $validated['processo_sei'] ?? null;
        $oferta->qtde_ofertada   = $validated['qtde_ofertada'];
        $oferta->valor_estimado  = $validated['valor_estimado'];
        
        $oferta->ofertante_nome  = $validated['ofertante_nome'];
        // O banco espera 'ofertante_email', mas o form envia 'ofertante_email'
        $oferta->ofertante_email = $validated['ofertante_email'];
        $oferta->ofertante_telefone = $validated['ofertante_telefone'];

        $oferta->fotos_paths     = json_encode($paths);
       $statusForm = $request->input('status', 'disponivel');
        $dataOferta = \Carbon\Carbon::parse($request->data_oferta);
        $estaExpirada = $dataOferta->isPast() && !$dataOferta->isToday();

        // 3. Grava no banco o status correto entre os 4 possíveis
        if ($estaExpirada) {
            $oferta->status = 'expirado';
        } else {
            // Aqui ele aceita: disponivel, em_analise ou esgotado
            $oferta->status = $statusForm;
        }

        $oferta->save();

        $adminEmails = config('ofertas.admin_emails', []);
        if (!empty($adminEmails)) {
            try {
                Mail::to($adminEmails)->send(new AdminOfertaNovaMail($oferta));
            } catch (\Exception $e) {
                // Erro de e-mail não trava a aplicação
            }
        }

        return redirect()->route('ofertas.index')
            ->with('success', 'Oferta cadastrada com sucesso!');
    }

   
}