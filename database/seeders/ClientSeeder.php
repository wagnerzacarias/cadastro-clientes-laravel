<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::truncate();

        $clientes = [
            [
                'name' => 'Maria Silva',
                'document' => '123.456.789-00',
                'cep' => '01001-000',
                'street' => 'Praça da Sé',
                'number' => '100',
                'neighborhood' => 'Centro',
                'city' => 'São Paulo',
                'state' => 'SP',
                'phone' => '(11) 91234-5678',
                'email' => 'maria@example.com',
            ],
            [
                'name' => 'Empresa XPTO LTDA',
                'document' => '12.345.678/0001-90',
                'cep' => '30130-010',
                'street' => 'Av. Afonso Pena',
                'number' => '500',
                'neighborhood' => 'Centro',
                'city' => 'Belo Horizonte',
                'state' => 'MG',
                'phone' => '(31) 98888-9999',
                'email' => 'contato@xpto.com.br',
            ],
            [
                'name' => 'João Pereira',
                'document' => '987.654.321-00',
                'cep' => '20040-020',
                'street' => 'Rua da Assembleia',
                'number' => '45',
                'neighborhood' => 'Centro',
                'city' => 'Rio de Janeiro',
                'state' => 'RJ',
                'phone' => '(21) 97777-6666',
                'email' => 'joao@example.com',
            ],
        ];

        foreach ($clientes as $c) {
            Client::create($c);
        }
    }
}
