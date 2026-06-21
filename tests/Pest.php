<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case + banco limpo
|--------------------------------------------------------------------------
| Feature e Browser tocam o banco, então recriamos o schema a cada teste
| (RefreshDatabase). Unit roda sem banco — fica de fora de propósito,
| é o que mantém os testes de unidade rápidos.
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Browser');

/*
|--------------------------------------------------------------------------
| Grupos (suites lógicas)
|--------------------------------------------------------------------------
| Marca os testes de navegador como 'acceptance' (fluxos de aceitação,
| o que o usuário vê). Tudo junto = regressão. Veja docs/02-executando-testes.md.
*/

pest()->group('acceptance')->in('Browser');
