<?php

/**
 * Configuração global do projeto.
 *
 * O Composer carrega este arquivo automaticamente.
 * Para trocar banco, senha ou chave da IA, edite aqui.
 */
const APP_NAME = 'Mercado Vida';

const DB_CONFIG = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'name' => 'devweb_chatbot',
    'user' => 'root',
    'pass' => '',
];

const OPENROUTER_CONFIG = [
    'api_key' => 'YOUR_OPENROUTER_API_KEY', // Substitua pela sua chave de API do OpenRouter
    'model' => 'openrouter/owl-alpha', // Exemplo de modelo, substitua pelo desejado
    // 'model' => 'nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free',
];

const CONFIG = [
    'app_name' => APP_NAME,
    'db' => DB_CONFIG,
    'openrouter' => OPENROUTER_CONFIG,
];
