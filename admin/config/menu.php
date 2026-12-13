<?php

return [

    'adminMenuItems' => [

        // Dashboard (não precisa de parâmetro)
        [
            'title' => 'Painel',
            'icon' => 'speedometer',
            'route' => 'tyro-dashboard.index',
            'role' => ['admin', 'manager'],
        ],

        // Configurações (não precisa de parâmetro)
        [
            'title' => 'Configurações',
            'icon' => 'settings',
            'route' => 'tyro-dashboard.settings.system.index',
            'role' => ['admin', 'manager'],
        ],

        // Vídeos (painel separado do TyroDashboard)
        [
            'title' => 'Vídeos',
            'icon' => 'video',
            'route' => 'admin.videos.index',
            'role' => ['admin', 'manager', 'editor'],
        ],

        // NOTE: Itens de recurso (Atrações, Cardápio, Galeria, Planos,
        // Depoimentos, FAQs) são gerenciados automaticamente pelo TyroDashboard
        // via seção $allResources no sidebar. Não adicionar aqui para evitar
        // erro de parâmetro {resource} ausente na rota resources.index.

    ],

    'commonMenuItems' => [],

    'userMenuItems' => [

    ],

];