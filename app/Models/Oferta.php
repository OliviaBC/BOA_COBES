<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


    class Oferta extends Model
    {
        use HasFactory;

        protected $table = 'ofertas';

        protected $fillable = [
            'nome',
            'categoria_id',
            'secretaria_id',
            'unidade_id',
            'descricao',
            'data_oferta',
            'processo_sei',
            'qtde_ofertada',
            'qtde_disponivel',
            'ofertante_nome',
            'ofertante_email',
            'ofertante_telefone',
            'ofertante_rf',
            'valor_estimado',
            'expira_em',
            'status',
            'justificativa_admin',
        ];

        
        protected $casts = [
            'expira_em'   => 'date',
            'data_oferta' => 'date',
            'fotos_paths' => 'array',
        ];


        public function scopeVisiveisNaTela($query)
        {
        // Remova o primeiro return para que o filtro completo funcione
            return $query->whereNotIn('status', ['esgotado', 'expirado']) // Use strings simples se não tiver as constantes
                        ->where(function ($q) {
                            $q->whereNull('data_oferta') // No seu banco a coluna é data_oferta
                            ->orWhere('data_oferta', '>=', \Carbon\Carbon::today());
                        });
}
        


        public function unidade()
        {
            // O segundo parâmetro 'unidade_id' deve ser exatamente o nome da coluna no seu banco
            return $this->belongsTo(Unidade::class, 'unidade_id');
        }

        public function secretaria()
        {
            return $this->belongsTo(Secretaria::class, 'secretaria_id');
        }

        public function categoria() 
        { 
            return $this->belongsTo(Categoria::class, 'categoria_id'); 
        }

        public function scopeCategoria($query, $categoriaId)
        {
            if (!empty($categoriaId)) {
                $query->where('categoria_id', $categoriaId);
            }
            return $query;
        }

        public function scopeStatus($query, $status = null)
        {
         if (!empty($status)) {
                $query->where('status', $status);
            }
            return $query;
        }

        // Use este Accessor para calcular o status em tempo real
        public function getStatusAttribute() 
        {
            // Verifica se existe data de expiração e se ela já passou
            if ($this->data_expiracao && \Carbon\Carbon::parse($this->data_expiracao)->isPast()) {
                return 'expirado';
            }
            
            // Caso contrário, retorna o status original do banco
            return $this->attributes['status'] ?? 'indisponivel';
        }

        public function scopeBuscaTexto($query, $texto)
        {
            if (!empty($texto)) {
                $query->where(function ($q) use ($texto) {
                    $q->where('nome', 'like', "%{$texto}%");
                    if (in_array('descricao', $this->fillable)) {
                        $q->orWhere('descricao', 'like', "%{$texto}%");
                    }
                });
            }
            return $query;
        }

        /**
         * Tempo restante até expiração (ex.: "2d 3h").
         * Como expira_em é DATE, usamos o fim do dia.
         */
        public function tempoRestante(): ?string
        {
            // Ajustado para usar 'data_oferta' conforme seu banco
            if (!$this->data_oferta) return null;

            $dataExpira = \Carbon\Carbon::parse($this->data_oferta)->endOfDay();
            
            if ($dataExpira->isPast()) return 'expirado';

            return \Carbon\Carbon::now()->diffForHumans($dataExpira, [
                'parts'  => 1,
                'short'  => true,
                'syntax' => \Carbon\Carbon::DIFF_ABSOLUTE,
            ]);
        }

        // Relacionamentos (se quiser):
        /*public function categoria() { 
            return $this->belongsTo(Categoria::class, 'categoria_id'); 
        }*/
    }
