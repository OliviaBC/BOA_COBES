
<?php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $table = 'ofertas';

    protected $fillable = [
        'nome',
        'quantidade',
        'foto',
        'categoria_id',
        'status',
        'expira_em',
        'unidade',
        'secretaria',
        'contato_nome',
        'contato_telefone',
        'contato_email'
       // 'descricao', 
    ];

    protected $dates = ['expira_em'];

    public const STATUS_DISPONIVEL = 'disponivel';
    public const STATUS_EM_ANALISE = 'em_analise';
    public const STATUS_ESGOTADO   = 'esgotado';
    public const STATUS_EXPIRADO   = 'expirado';


    public function scopeVisiveisNaTela($query)
    {
        return $query->whereNotIn('status', [self::STATUS_ESGOTADO, self::STATUS_EXPIRADO])
                     ->where(function($q) {
                         $q->whereNull('expira_em')->orWhere('expira_em', '>=', Carbon::today());
                     });
    }

    public function scopeCategoria($query, $categoriaId)
    {
        if (!empty($categoriaId)) {
            $query->where('categoria_id', $categoriaId);
        }
        return $query;
    }

    public function scopeStatus($query, $status)
    {
        if (!empty($status)) {
            $query->where('status', $status);
        }
        return $query;
    }

    public function scopeBuscaTexto($query, $texto)
    {
        if (!empty($texto)) {
            $query->where(function($q) use ($texto) {
                $q->where('nome', 'like', "%{$texto}%");
                if (in_array('descricao', $this->fillable)) {
                    $q->orWhere('descricao', 'like', "%{$texto}%");
                }
            });
        }
        return $query;
    }

    /**
     * Helper: tempo restante até expiração (string tipo "2d 3h").
     * Como expira_em é DATE, usamos fim do dia.
     */
    public function tempoRestante(): ?string
    {
        if (!$this->expira_em) return null;

        $expiraNoFimDoDia = Carbon::parse($this->expira_em)->endOfDay();
        if ($expiraNoFimDoDia->isPast()) return 'expirado';

        return Carbon::now()->diffForHumans($expiraNoFimDoDia, [
            'parts' => 2,
            'short' => true,
            'syntax' => Carbon::DIFF_ABSOLUTE
        ]); // ex.: "2d 3h"
    }

    // Se quiser relacionamento:
    // public function categoria() { return $this->belongsTo(Category::class, 'categoria_id'); }
}
