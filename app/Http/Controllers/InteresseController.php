<?php

namespace App\Http\Controllers;

use App\Models\Interesse;
use App\Models\Oferta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use PDF; 

class InteresseController extends Controller
{
    public function store(Request $request, $ofertaId)
    {
        $oferta = Oferta::findOrFail($ofertaId);
        
        // Ajustado para os nomes da sua Migration
        $request->validate([
            'quantidade' => "required|integer|min:1|max:{$oferta->qtde_disponivel}",
            'telefone' => 'required' 
        ]);

        $interesse = DB::transaction(function () use ($request, $oferta) {
            // 1. Registra usando os nomes exatos da sua Migration enviada anteriormente
            $novoInteresse = Interesse::create([
                'oferta_id' => $oferta->id,
                'user_id' => auth()->id(),
                'qtde_desejada' => $request->quantidade, // Nome na Migration
                'telefone' => $request->telefone,       // Nome na Migration
                'confirmed_at' => now(),
            ]);

            // 2. Subtrai a quantidade
            $oferta->decrement('qtde_disponivel', $request->quantidade);

            return $novoInteresse;
        });

        // 3. Envio de E-mail para Administradores
        // Mail::to('admin@gestao.com')->send(new \App\Mail\NovoInteresseMail($interesse));

        return back()->with([
            'success' => 'Interesse registrado com sucesso!',
            'interesse_id' => $interesse->id // Para facilitar a geração do recibo na volta
        ]);

        // TRAVA DE SEGURANÇA: Se não tiver vaga, cancela a operação
        if ($oferta->vagas_disponiveis <= 0) {
            return back()->withErrors(['vagas' => 'Desculpe, esta oferta acabou de esgotar!']);
        }

        // ... lógica de salvar o interesse ...
        
        // Diminui uma vaga após o sucesso
        $oferta->decrement('vagas_disponiveis');
    }

    // Função para o botão de Recibo de Retirada
    public function emitirReciboRetirada($id)
    {
        $interesse = Interesse::with(['oferta', 'user'])->findOrFail($id);
        $interesse->update(['recibo_issued_at' => now()]);
        
        $pdf = PDF::loadView('pdf.recibo_retirada', compact('interesse'));
        return $pdf->download("recibo_retirada_{$id}.pdf");
    }

    // Função para o botão de Recibo de Cancelamento
    public function emitirReciboCancelamento($id)
    {
        $interesse = Interesse::findOrFail($id);
        
        // Lógica extra: Se cancelar, devolvemos o estoque? 
        // Se sim, descomente abaixo:
        $interesse->oferta->increment('qtde_disponivel', $interesse->qtde_desejada);
        
        $interesse->update(['canceled_at' => now()]);

        $pdf = PDF::loadView('pdf.recibo_cancelamento', compact('interesse'));
        return $pdf->download("recibo_cancelamento_{$id}.pdf");
    }

     public function registrar(Request $request, $id)
    {
        // 1. Valida a quantidade enviada
        $request->validate(['quantidade' => 'required|integer|min:1'
        ], [
        // Personalização das mensagens
        'quantidade.required' => 'O campo quantidade é obrigatório.',
        'quantidade.min' => 'A quantidade deve ser de pelo menos 1.',
        'quantidade.integer' => 'Por favor, insira um número válido.',
    ]);

        $oferta = Oferta::findOrFail($id);


        if ($request->quantidade > $oferta->qtde_disponivel) {
            return back()->with('error', 'A quantidade desejada não pode ser maior que a disponível.');
        }

        // Lógica para registrar o interesse (Exemplo básico)
        // Aqui você salvaria no banco e subtrairia do estoque
        $oferta->decrement('qtde_disponivel', $request->quantidade);

        return redirect()->route('ofertas.index')->with('success', 'Interesse registrado com sucesso!');
}
}