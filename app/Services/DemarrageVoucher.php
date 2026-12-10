<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Démarre un voucher en vérifiant les règles qui demandent de lire la base :
 * une machine, comme un client, n'a qu'un seul voucher en cours à la fois.
 */
class DemarrageVoucher
{
    /** @throws LogicException avec un message affichable au client */
    public function demarrer(User $client, int $voucherId, int $machineId): Voucher
    {
        return DB::transaction(function () use ($client, $voucherId, $machineId) {
            // Verrous : une autre demande sur le même client, voucher ou machine
            // attend la fin de celle-ci avant de faire ses propres vérifications.
            User::lockForUpdate()->findOrFail($client->id);
            $voucher = Voucher::where('client_id', $client->id)->lockForUpdate()->findOrFail($voucherId);
            $machine = Machine::lockForUpdate()->findOrFail($machineId);

            if ($client->vouchers()->enCours()->exists()) {
                throw new LogicException('Vous avez déjà un voucher en cours.');
            }
            if ($machine->voucherEnCours()->exists()) {
                throw new LogicException('Cette machine vient d\'être prise. Choisissez-en une autre.');
            }

            // vérifie le reste : déjà utilisé, expiré, catégorie, statut de la machine
            $voucher->demarrer($machine);

            return $voucher;
        });
    }
}
