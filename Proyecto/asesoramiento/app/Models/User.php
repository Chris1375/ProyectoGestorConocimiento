<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail; // Si usaras verificacion de email
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Laravel\Sanctum\HasApiTokens; // Nota: Eliminamos esta linea porque daba error y no usamos API tokens por ahora


// Nota: Este modelo representa la tabla 'users' en la base de datos
class User extends Authenticatable
{
    // use HasApiTokens, HasFactory, Notifiable; // Nota: Eliminamos HasApiTokens de aqui
    use HasFactory, Notifiable; // Usar los traits necesarios


    // Nota: Columnas que se pueden "asignar masivamente" usando metodos como create() o update()
    // ¡Es crucial listar aqui todas las columnas que permites llenar directamente desde un array!
    protected $fillable = [
        'nombre',           // Nota: Añadimos nombre
        'documento_identidad', // Nota: Añadimos documento_identidad
        'email',
        'password',
        'rol',              // Nota: Añadimos rol
        // Nota: altura_metros, peso_kilogramos, fecha_nacimiento son nullable,
        // podrian listarse aqui si se llenan en el registro, o manejarse aparte.
        // Como los marcamos nullable, User::create() funcionara incluso si no se les da valor si estan aqui,
        // pero solo se llenaran si *se incluyen* en el array de creacion.
        // Los dejaremos fuera de fillable por ahora si asumimos que solo se llenan al actualizar info.
        // Si quieres que puedan llenarse en el registro (aunque no pidamos en el formulario)
        // o en metodos de asignacion masiva futuros, añadelos:
        // 'altura_metros',
        // 'peso_kilogramos',
        // 'fecha_nacimiento',
    ];

    // Nota: Columnas que se deben ocultar al serializar el modelo a array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    // Nota: Convertir automaticamente ciertos tipos de datos al obtenerlos del modelo
    protected $casts = [
        'email_verified_at' => 'datetime', // Convertir a objeto datetime
        'password' => 'hashed', // Nota: Laravel maneja el hash de password automaticamente
        'fecha_nacimiento' => 'date', // Nota: Convertir fecha_nacimiento a objeto date
    ];

    // --- Relaciones del modelo ---
    // Nota: Un usuario (nutricionista/admin) puede haber creado muchas dietas
    public function dietasCreadas()
    {
        // Nota: Relacion uno a muchos, un usuario tiene muchas dietas donde creado_por_id == user_id
        return $this->hasMany(Dieta::class, 'creado_por_id');
    }

    // Nota: Puedes añadir metodos auxiliares para chequear el rol mas facilmente
    public function esAdmin()
    {
        return $this->rol === 'administrador';
    }

    public function esNutricionista()
    {
        return $this->rol === 'nutricionista';
    }

     public function esDeportista()
    {
        return $this->rol === 'deportista';
    }
}