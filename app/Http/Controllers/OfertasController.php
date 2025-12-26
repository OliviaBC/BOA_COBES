<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ofertas;
use App\Models\Categoria;



class OfertasController extends Controller
{
    public function index(Request $request)
    {
        // Aceitar ambos nomes de query para compatibilidade
        $categoriaId = $request->input('categoria');
        $status      = $request->input('status');
        $texto       = $request->input('q', $request->input('search'));

        $ofertas = Ofertas::query()
            ->visiveisNaTela()
            ->categoria($categoriaId)
            ->status($status)
            ->buscaTexto($texto)
            ->orderBy('expira_em', 'asc')
            ->paginate(12)
            ->appends($request->query());

        // Se tiver tabela de categorias:
        $categorias = class_exists(Categoria::class) ? Categoria::orderBy('nome')->get() : collect();

        // Lista de status permitidos nos filtros da tela
        $statusOptions = [
            Ofertas::STATUS_DISPONIVEL => 'Disponível',
            Ofertas::STATUS_EM_ANALISE => 'Em análise',
            // Não mostramos esgotado/expirado na Tela de Ofertas
        ];

        return view('ofertas.index', compact('ofertas','categorias','statusOptions','categoriaId','status','texto'));
    }

    public function show(Request $request, $id)
    {
        $oferta = Ofertas::findOrFail($id);

        // Não mostrar no modal se expirada ou esgotada
        $expiraNoFimDoDia = $oferta->expira_em ? Carbon::parse($oferta->expira_em)->endOfDay() : null;
        $expiradaOuEsgotada =
            in_array($oferta->status, [Ofertas::STATUS_ESGOTADO, Ofertas::STATUS_EXPIRADO]) ||
            ($expiraNoFimDoDia && $expiraNoFimDoDia->isPast());

        if ($expiradaOuEsgotada) {
            // Se quiser manter a view antiga quando não for AJAX, pode checar:
            // if (!$request->expectsJson()) return abort(404);
            return response()->json(['message' => 'Oferta indisponível'], 404);
        }

        // Monta payload para o modal
        return response()->json([
            'id' => $oferta->id,
            'titulo' => $oferta->nome,
            'descricao' => $oferta->descricao ?? null,
            'secretaria' => $oferta->secretaria ?? null,
            'unidade' => $oferta->unidade,
            'categoria' => method_exists($oferta, 'categoria') && $oferta->categoria ? $oferta->categoria->nome : null,
            'categoria_id' => $oferta->categoria_id,
            'quantidade_total' => $oferta->quantidade, 
            'quantidade_disponivel' => $oferta->quantidade, 
            'contato' => [
                'nome' => $oferta->contato_nome ?? null,
                'telefone' => $oferta->contato_telefone ?? null,
                'email' => $oferta->contato_email ?? null,
            ],
            'status' => $oferta->status,
            'expira_em' => $oferta->expira_em ? Carbon::parse($oferta->expira_em)->format('d/m/Y') : null,
            'tempo_restante' => $oferta->tempoRestante(),
            'foto_principal' => $oferta->foto,
        ]);
    }

    public function create()
    {
        $categorias = class_exists(Categoria::class) ? Categoria::orderBy('nome')->get() : collect();
        return view('ofertas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome'          => ['required','string','max:255'],
            'quantidade'    => ['required','integer','min:0'],
            'foto'          => ['nullable','image','max:2048'],
            'categoria_id'  => ['required','integer'],
            'status'        => ['required','in:disponivel,em_analise,esgotado,expirado'],
            'expira_em'     => ['nullable','date'],
            'unidade'       => ['required','string','max:255'],
            'secretaria'        => ['nullable','string','max:255'],
            'contato_nome'      => ['nullable','string','max:255'],
            'contato_telefone'  => ['nullable','string','max:50'],
            'contato_email'     => ['nullable','email','max:255'],
            'descricao'         => ['nullable','string'],
        ]);

        if ($request->hasFile('foto')) {
            // Armazena em storage/app/public/ofertas
            $data['foto'] = $request->file('foto')->store('ofertas', 'public');
        }

        // Regras de negócio:
        // 1) Se quantidade == 0 → esgotado
        if ((int)$data['quantidade'] === 0) {
            $data['status'] = Ofertas::STATUS_ESGOTADO;
        }

        // 2) Se expira_em passado → expirado
        if (!empty($data['expira_em'])) {
            $expiraNoFimDoDia = Carbon::parse($data['expira_em'])->endOfDay();
            if (Carbon::now()->greaterThan($expiraNoFimDoDia)) {
                $data['status'] = Ofertas::STATUS_EXPIRADO;
            }
        }

        Ofertas::create($data);

        return redirect()->route('ofertas.index')->with('success', 'Oferta cadastrada com sucesso!');
    }

    /**
     * (Opcional) Se você tiver a ação "Tenho Interesse"
     */
    public function tenhoInteresse(Request $request, $id)
    {
        $oferta = Ofertas::findOrFail($id);

        $expiraNoFimDoDia = $oferta->expira_em ? Carbon::parse($oferta->expira_em)->endOfDay() : null;
        if (in_array($oferta->status, [Ofertas::STATUS_ESGOTADO, Ofertas::STATUS_EXPIRADO]) ||
            ($expiraNoFimDoDia && $expiraNoFimDoDia->isPast())) {
            return back()->with('error', 'Oferta indisponível.');
        }

        // Aqui você registraria interesse (criar tabela 'interesses' se quiser)
        // Ex.: Interest::create([...]);

        // Atualiza status para "em análise"
        $oferta->update(['status' => Ofertas::STATUS_EM_ANALISE]);

        return back()->with('success', 'Interesse registrado. A oferta entrou em análise.');
    }
}