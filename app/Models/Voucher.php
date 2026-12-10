<?php

namespace App\Models;

use App\Enums\StatutMachine;
use App\Enums\StatutVoucher;
use App\Models\Concerns\DureeLisible;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;
use LogicException;

/**
 * Temps de jeu donné à un client à partir d'un forfait.
 * Aucun champ n'est remplissable par formulaire : on passe par les méthodes ci-dessous.
 */
class Voucher extends Model
{
    use DureeLisible;

    /** Un voucher non utilisé expire au bout de ce nombre de jours. */
    public const JOURS_VALIDITE = 30;

    protected function casts(): array
    {
        return [
            'duree_minutes' => 'integer',
            'date_attribution' => 'immutable_datetime',
            'date_expiration' => 'immutable_datetime',
            'date_debut' => 'immutable_datetime',
            'date_fin' => 'immutable_datetime',
        ];
    }

    /** Filtre « en cours » : démarré et pas encore fini. Usage : Voucher::enCours()->get() */
    public function scopeEnCours(Builder $requete): void
    {
        $requete->where('date_fin', '>', CarbonImmutable::now());
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function attribuePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attribue_par_id');
    }

    public function forfait(): BelongsTo
    {
        return $this->belongsTo(Forfait::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieMachine::class, 'categorie_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    /** Crée et enregistre un voucher : recopie la durée et la catégorie du forfait. */
    public static function attribuer(User $client, Forfait $forfait, User $personnel): self
    {
        $maintenant = CarbonImmutable::now();

        $voucher = new self;
        $voucher->code = self::genererCode();
        $voucher->client()->associate($client);
        $voucher->forfait()->associate($forfait);
        $voucher->attribuePar()->associate($personnel);
        $voucher->duree_minutes = $forfait->duree_minutes;
        $voucher->categorie_id = $forfait->categorie_id;
        $voucher->date_attribution = $maintenant;
        $voucher->date_expiration = $maintenant->addDays(self::JOURS_VALIDITE);
        $voucher->save();

        return $voucher;
    }

    /** Code lisible, ex. CG-7F3K-92QA (sans 0/O ni 1/I pour éviter les confusions). */
    private static function genererCode(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return 'CG-'.substr($code, 0, 4).'-'.substr($code, 4);
    }

    /** Correction par le personnel, seulement tant que le voucher n'a pas démarré. */
    public function modifierDuree(int $minutes): void
    {
        if ($this->estDemarre()) {
            throw new LogicException('Impossible de modifier la durée d\'un voucher déjà démarré.');
        }
        if ($minutes <= 0) {
            throw new InvalidArgumentException('La durée doit être supérieure à 0.');
        }

        $this->duree_minutes = $minutes;
        $this->save();
    }

    /**
     * Démarre le voucher sur une machine (pas de pause : la fin est fixée tout de suite).
     * La règle « pas deux vouchers en cours » demande des verrous : passer par
     * App\Services\DemarrageVoucher, jamais par cette méthode directement.
     */
    public function demarrer(Machine $machine): void
    {
        if ($this->estDemarre()) {
            throw new LogicException('Ce voucher a déjà été utilisé.');
        }
        if ($this->estExpire()) {
            throw new LogicException('Ce voucher a expiré.');
        }
        if ($machine->categorie_id !== $this->categorie_id) {
            throw new LogicException('Cette machine n\'est pas de la catégorie prévue par le voucher.');
        }
        if ($machine->statut !== StatutMachine::Disponible) {
            throw new LogicException('Cette machine n\'est pas disponible.');
        }

        $maintenant = CarbonImmutable::now();
        $this->machine()->associate($machine);
        $this->date_debut = $maintenant;
        $this->date_fin = $maintenant->addMinutes($this->duree_minutes);
        $this->save();
    }

    public function estDemarre(): bool
    {
        return $this->date_debut !== null;
    }

    public function estExpire(): bool
    {
        return ! $this->estDemarre()
            && $this->date_expiration !== null
            && $this->date_expiration->lessThanOrEqualTo(CarbonImmutable::now());
    }

    public function statut(): StatutVoucher
    {
        if (! $this->estDemarre()) {
            return $this->estExpire() ? StatutVoucher::Expire : StatutVoucher::NonUtilise;
        }

        return $this->date_fin->greaterThan(CarbonImmutable::now())
            ? StatutVoucher::EnCours
            : StatutVoucher::Termine;
    }

    /** Minutes restantes (0 si terminé, durée complète si pas encore démarré). */
    public function minutesRestantes(): int
    {
        if (! $this->estDemarre()) {
            return $this->duree_minutes;
        }

        $secondes = $this->date_fin->getTimestamp() - CarbonImmutable::now()->getTimestamp();

        return max(0, (int) ceil($secondes / 60));
    }
}
