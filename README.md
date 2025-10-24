# cadastro-clientes-laravel

Projeto Laravel (esqueleto) para cadastro de clientes com ViaCEP, máscaras e seeder de exemplo.

## Como usar

1. Descompacte o projeto.
2. Instale dependências com Composer e NPM:
   ```bash
   composer install
   npm install
   npm run dev
   ```
3. Copie o arquivo `.env.example` para `.env` e ajuste se necessário:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure o banco de dados MySQL (padrão no `.env`):
   ```
   DB_DATABASE=cadastro_clientes
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Rode migrations e seeders:
   ```bash
   php artisan migrate --seed
   ```

6. Crie um usuário via Tinker para acessar (se necessário):
   ```bash
   php artisan tinker
   >>> \App\Models\User::create(['name'=>'Admin','email'=>'admin@example.com','password'=>bcrypt('123456')]);
   ```

7. Inicie:
   ```bash
   php artisan serve
   ```

Acesse: http://127.0.0.1:8000

## Conteúdo principal
- Model: `app/Models/Client.php`
- Controller: `app/Http/Controllers/ClientController.php`
- FormRequest: `app/Http/Requests/StoreClientRequest.php`
- Migration: `database/migrations/2025_10_23_000000_create_clients_table.php`
- Seeder: `database/seeders/ClientSeeder.php`
- Views: `resources/views/clients/*`
- JS: `public/js/viacep.js`, `public/js/masks.js`

## Observações
- O preenchimento do endereço via CEP usa a API pública ViaCEP (`https://viacep.com.br/ws/{CEP}/json/`).
- O projeto foi configurado para uso com MySQL por padrão.
