<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Session extends BaseConfig
{
    /**
     * Driver de sesión: 'CodeIgniter\Session\Handlers\FileHandler'
     */
    public string $driver = 'CodeIgniter\Session\Handlers\FileHandler';

    /**
     * Cookie para sesión
     */
    public string $cookieName = 'ci_session';

    /**
     * Tiempo de expiración de la sesión (en segundos)
     */
    public int $expiration = 7200;

    /**
     * Tiempo hasta que se regenera el ID de sesión
     */
    public int $timeToUpdate = 300;

    /**
     * Path donde se guardan los archivos de sesión
     */
    public string $savePath = WRITEPATH . 'session';

    /**
     * Nombre de la cookie de sesión (opcional)
     */
    public string $cookieDomain = '';
    public string $cookiePath = '/';
    public bool $cookieSecure = false;
    public bool $cookieHTTPOnly = true;
    public string $cookieSameSite = 'Lax';

    /**
     * Activar/Desactivar encriptación
     */
    public bool $encryptCookie = false;

    /**
     * IP que se vincula a la sesión
     */
    public bool $matchIP = false;

    /**
     * Nombre de la sesión si se destruye
     */
    public bool $regenerateDestroy = false;
}

