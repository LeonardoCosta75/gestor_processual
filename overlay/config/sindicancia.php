<?php

return [
    // Feriados nacionais que não contam como dia útil (Y-m-d). Edite conforme o calendário da unidade.
    'feriados' => [
        // 2026
        '2026-04-03', '2026-04-21', '2026-05-01', '2026-09-07', '2026-10-12', '2026-11-02', '2026-11-15', '2026-11-20', '2026-12-25',
        // 2027
        '2027-01-01', '2027-03-26', '2027-04-21', '2027-05-01', '2027-09-07', '2027-10-12', '2027-11-02', '2027-11-15', '2027-11-20', '2027-12-25',
    ],

    // Tipos de processo
    'tipos' => ['Sind' => 'Sindicância', 'IPM' => 'Inquérito Policial Militar', 'PA' => 'Processo Administrativo'],

    // Extensões e tamanho máximo (KB) dos anexos
    'anexos_ext' => 'pdf,jpg,jpeg,png',
    'anexos_max_kb' => 512000,
];
