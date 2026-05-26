<?php

/**
 * Base de conhecimento do mercado (dados fictícios).
 *
 * Este arquivo concentra as informações que a IA deve usar nas respostas.
 * Você pode editar qualquer campo quando quiser.
 */
return [
    'nome' => 'Mercado Vida',
    'descricao' => 'Mercado local com alimentos frescos, itens de mercearia e atendimento rápido para toda a família.',

    'endereco' => 'Av. das Palmeiras, 245 - Centro, Belo Horizonte - MG',
    'ponto_referencia' => 'Próximo à Praça Central, ao lado do posto de gasolina',
    'telefone' => '(31) 3344-1020',
    'whatsapp' => '(31) 99876-5544',
    'email' => 'contato@mercadovida.com.br',
    'site' => 'www.mercadovida.com.br',

    'horario' => [
        'segunda_a_sexta' => '07:00 às 22:00',
        'sabado' => '07:00 às 20:00',
        'domingo' => '08:00 às 14:00',
        'feriados' => 'Aberto em horários especiais, consulte antes',
    ],

    'servicos' => [
        'Padaria e confeitaria com pães frescos',
        'Hortifruti com frutas e verduras selecionadas',
        'Mercearia completa com itens de limpeza',
        'Frios, laticínios e bebidas geladas',
        'Produtos de higiene pessoal e pet shop',
        'Ofertas semanais e promoções especiais',
        'Atendimento para retirada rápida',
        'Pedidos para delivery via WhatsApp',
    ],

    'especialistas' => [
        'Gerente de loja: João Silva',
        'Supervisor de perecíveis: Carla Souza',
        'Responsável pelo açougue: Marcos Oliveira',
        'Atendimento ao cliente: Ana Pereira',
    ],

    'convenios' => [
        'Cartões de crédito Visa e MasterCard',
        'Cartões de débito',
        'Vale alimentação',
        'Pix',
    ],

    'formas_pagamento' => [
        'Dinheiro',
        'Pix',
        'Cartão de débito',
        'Cartão de crédito',
        'Voucher de alimentação',
    ],

    'faixa_valores' => [
        'sacola_basica' => 'A partir de R$ 45,00',
        'kit_higiene' => 'A partir de R$ 35,00',
        'bebidas' => 'A partir de R$ 5,00',
        'laticinios' => 'A partir de R$ 8,00',
        'observacao' => 'Preços estimados podem variar conforme promoções e disponibilidade do estoque.',
    ],

    'politicas' => [
        'troca' => 'Produtos com defeito podem ser trocados em até 7 dias mediante apresentação de nota fiscal.',
        'cancelamento' => 'Pedidos podem ser cancelados até 30 minutos antes da retirada.',
        'entrega' => 'Delivery disponível para pedidos via WhatsApp conforme área de cobertura.',
        'garantia' => 'Qualidade garantida nos produtos frescos e perecíveis.',
    ],

    'agendamento' => [
        'canais' => 'WhatsApp, telefone ou direto na loja',
        'dados_necessarios' => 'Nome completo, telefone e detalhes do pedido',
        'tempo_medio_confirmacao' => 'Resposta em até 30 minutos em horário comercial',
    ],

    'faq' => [
        [
            'pergunta' => 'Fazem entrega em domicílio?',
            'resposta' => 'Sim, entregamos pedidos via WhatsApp para a região atendida.',
        ],
        [
            'pergunta' => 'Aceitam vale alimentação?',
            'resposta' => 'Aceitamos vale alimentação e cartões de refeição conforme convênio.',
        ],
        [
            'pergunta' => 'Quais são as promoções da semana?',
            'resposta' => 'Temos ofertas semanais em hortifruti, mercearia e bebidas. Pergunte no chat pelo destaque da semana.',
        ],
        [
            'pergunta' => 'Como faço pedido para retirada?',
            'resposta' => 'Envie seu pedido pelo WhatsApp ou telefone e retire na loja no horário combinado.',
        ],
        [
            'pergunta' => 'Onde fica o supermercado?',
            'resposta' => 'Ficamos na Av. das Palmeiras, 245 - Centro, Belo Horizonte - MG, próximo à Praça Central.',
        ],
    ],
];
