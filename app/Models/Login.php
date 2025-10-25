<?php namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de ejemplo para manejo de login/usuarios.
 *
 * @package App\Models
 */
class Login extends Model
{
    protected $table = 'users';
    protected $allowedFields = ['username','password','email'];

    /**
     * Retorna un usuario de ejemplo (método de demostración).
     *
     * @return array
     */
    public function getSampleUser(): array
    {
        return [
            'id' => 1,
            'username' => 'ariana',
            'email' => 'ariana@gmail.com'
        ];
    }

    /**
     * Método de login - ejemplo (reemplazar por lógica real).
     *
     * @param string $username
     * @param string $password
     * @return bool True si las credenciales son válidas.
     */
    public function login(string $username, string $password): bool
    {
       
        return ($username === 'ariana' && $password === '12345');
    }
}
