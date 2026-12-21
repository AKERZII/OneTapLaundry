<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Administrador extends Authenticatable
{
    use Notifiable;

    protected $table = 'administradores';
    public $timestamps = false;

    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'usuario',
        'contraseña',
        'rol',  // ← Asegúrate que está aquí
        'estado',
        'avatar',
        'google_id',
        'google_token',
        'google_refresh_token'
    ];

    protected $hidden = [
        'contraseña',
        'google_token',
        'google_refresh_token'
    ];

    public function getAuthPassword()
    {
        return $this->contraseña;
    }

    // =============================================
    // NUEVOS MÉTODOS PARA VERIFICACIÓN DE ROLES
    // =============================================

    /**
     * Verificar si el administrador es MASTER
     */
    public function esMaster()
    {
        return $this->rol === 'master' || $this->rol === 'Admin Principal';
    }

    /**
     * Verificar si el administrador es BASE
     */
    public function esBase()
    {
        return $this->rol === 'base' || $this->rol === 'Administrador';
    }

    /**
     * Verificar si puede eliminar (solo master)
     */
    public function puedeEliminar()
    {
        return $this->esMaster();
    }

    /**
     * Verificar si puede editar (ambos)
     */
    public function puedeEditar()
    {
        return true; // Todos pueden editar
    }

    /**
     * Verificar si puede crear (ambos)
     */
    public function puedeCrear()
    {
        return true; // Todos pueden crear
    }

    // Accessors existentes
    public function getNombreCompletoAttribute()
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return asset('img/default-admin.png');
    }

    public function getTieneAvatarAttribute()
    {
        return !empty($this->avatar) && Storage::disk('public')->exists($this->avatar);
    }

    // Estado
    public function getEstadoTextoAttribute()
    {
        return $this->estado ? 'Activo' : 'Inactivo';
    }

    public function getEstadoBadgeAttribute()
    {
        return $this->estado
            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
    }

    public function getEstadoColorAttribute()
    {
        return $this->estado ? 'green' : 'red';
    }

    // Métodos para Google
    public function hasGoogleAccount()
    {
        return !is_null($this->google_id);
    }
}