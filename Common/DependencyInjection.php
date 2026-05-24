<?php

declare(strict_types=1);

require_once __DIR__ . '/ClassLoader.php';

final class DependencyInjection
{
    // inicia el cargador de clases
    public static function boot(): void
    {
        ClassLoader::register();
    }

    // crea la conexion principal a la base de datos
    public static function getConnection(): Connection
    {
        ClassLoader::loadClass('Connection');

        return new Connection(
            host: '127.0.0.1',
            port: 3306,
            database: 'crud_usuarios',
            username: 'root',
            password: '',
            charset: 'utf8mb4'
        );
    }

    // retorna la instancia de pdo
    public static function getPdo(): PDO
    {
        return self::getConnection()->createPdo();
    }

    // retorna el mapper de persistencia
    public static function getUserPersistenceMapper(): UserPersistenceMapper
    {
        ClassLoader::loadClass('UserPersistenceMapper');

        return new UserPersistenceMapper();
    }

    // crea el repositorio principal de usuarios
    public static function getUserRepository(): UserRepositoryMySQL
    {
        ClassLoader::loadClass('UserRepositoryMySQL');

        return new UserRepositoryMySQL(
            self::getPdo(),
            self::getUserPersistenceMapper()
        );
    }

    // retorna el caso de uso para crear usuarios
    public static function getCreateUserUseCase(): CreateUserUseCase
    {
        ClassLoader::loadClass('CreateUserService');

        $repo = self::getUserRepository();

        return new CreateUserService($repo, $repo);
    }

    // retorna el caso de uso para actualizar usuarios
    public static function getUpdateUserUseCase(): UpdateUserUseCase
    {
        ClassLoader::loadClass('UpdateUserService');

        $repo = self::getUserRepository();

        return new UpdateUserService($repo, $repo, $repo);
    }

    // retorna el caso de uso para eliminar usuarios
    public static function getDeleteUserUseCase(): DeleteUserUseCase
    {
        ClassLoader::loadClass('DeleteUserService');

        $repo = self::getUserRepository();

        return new DeleteUserService($repo, $repo);
    }

    // retorna el caso de uso para buscar usuario por id
    public static function getGetUserByIdUseCase(): GetUserByIdUseCase
    {
        ClassLoader::loadClass('GetUserByIdService');

        return new GetUserByIdService(self::getUserRepository());
    }

    // retorna el caso de uso para listar usuarios
    public static function getGetAllUsersUseCase(): GetAllUsersUseCase
    {
        ClassLoader::loadClass('GetAllUsersService');

        return new GetAllUsersService(self::getUserRepository());
    }

    // retorna el mapper usado en la capa web
    public static function getUserWebMapper(): UserWebMapper
    {
        ClassLoader::loadClass('UserWebMapper');

        return new UserWebMapper();
    }

    // retorna el caso de uso para login
    public static function getLoginUseCase(): LoginUseCase
    {
        ClassLoader::loadClass('LoginService');

        return new LoginService(self::getUserRepository());
    }

    // crea el controlador principal de usuarios
    public static function getUserController(): UserController
    {
        ClassLoader::loadClass('UserController');

        return new UserController(
            self::getCreateUserUseCase(),
            self::getUpdateUserUseCase(),
            self::getGetUserByIdUseCase(),
            self::getGetAllUsersUseCase(),
            self::getDeleteUserUseCase(),
            self::getUserWebMapper()
        );
    }
}