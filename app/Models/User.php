<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'entreprise_id', 'telephone', 'actif', 'notifications_email_actives', 'notifications_sms_actives', 'client_id', 'fournisseur_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use BelongsToEntreprise, HasApiTokens, HasFactory, HasRoles, LogsTenantActivity, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'est_super_admin' => 'boolean',
            'notifications_email_actives' => 'boolean',
            'notifications_sms_actives' => 'boolean',
            'derniere_connexion_at' => 'datetime',
        ];
    }

    public function employe(): HasOne
    {
        return $this->hasOne(Employe::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Un utilisateur « portail » (Client ou Fournisseur, §3 du cahier) n'a
     * aucun rôle interne : son accès se limite aux endpoints /portail/*,
     * scopés directement sur client_id / fournisseur_id.
     */
    public function estUtilisateurPortail(): bool
    {
        return $this->client_id !== null || $this->fournisseur_id !== null;
    }
}
