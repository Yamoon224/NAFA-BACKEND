<?php

return [

    /*
     * Rôles standards provisionnés pour chaque nouvelle entreprise. Une entreprise
     * peut ensuite personnaliser les permissions de ses propres rôles (ils lui
     * appartiennent, cf. Spatie teams / entreprise_id).
     */
    'standards' => [
        'admin-entreprise' => [
            'entreprise.parametres.gerer',
            'entreprise.utilisateurs.gerer',
            'rh.employes.voir',
            'rh.employes.gerer',
            'rh.contrats.gerer',
            'rh.conges.voir',
            'rh.conges.valider_rh',
            'rh.documents.gerer',
            'presence.voir_equipe',
            'presence.gerer_regles',
            'presence.valider_feuilles',
        ],
        'responsable-rh' => [
            'rh.employes.voir',
            'rh.employes.gerer',
            'rh.contrats.gerer',
            'rh.conges.voir',
            'rh.conges.valider_rh',
            'rh.documents.gerer',
            'presence.voir_equipe',
            'presence.gerer_regles',
        ],
        'comptable' => [],
        'responsable-achats' => [],
        'commercial-facturation' => [],
        'manager' => [
            'rh.employes.voir',
            'rh.conges.voir',
            'rh.conges.valider_manager',
            'presence.voir_equipe',
            'presence.valider_feuilles',
        ],
        'agent-support' => [],
        'employe' => [
            'rh.conges.demander',
            'presence.pointer',
        ],
    ],

];
