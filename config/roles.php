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
            'cpt.parametrage.gerer',
            'cpt.ecritures.voir',
            'cpt.ecritures.saisir',
            'achats.fournisseurs.gerer',
            'achats.demandes.creer',
            'achats.demandes.valider',
            'achats.commandes.gerer',
            'achats.receptions.gerer',
            'achats.stock.voir',
            'ventes.clients.gerer',
            'ventes.devis.gerer',
            'ventes.factures.gerer',
            'ventes.paiements.gerer',
            'support.tickets.creer',
            'support.tickets.voir_tous',
            'support.tickets.gerer',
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
            'support.tickets.creer',
        ],
        'comptable' => [
            'cpt.parametrage.gerer',
            'cpt.ecritures.voir',
            'cpt.ecritures.saisir',
            'achats.stock.voir',
            'support.tickets.creer',
        ],
        'responsable-achats' => [
            'achats.fournisseurs.gerer',
            'achats.demandes.creer',
            'achats.demandes.valider',
            'achats.commandes.gerer',
            'achats.receptions.gerer',
            'achats.stock.voir',
            'support.tickets.creer',
        ],
        'commercial-facturation' => [
            'ventes.clients.gerer',
            'ventes.devis.gerer',
            'ventes.factures.gerer',
            'ventes.paiements.gerer',
            'support.tickets.creer',
        ],
        'manager' => [
            'rh.employes.voir',
            'rh.conges.voir',
            'rh.conges.valider_manager',
            'presence.voir_equipe',
            'presence.valider_feuilles',
            'achats.demandes.creer',
            'support.tickets.creer',
        ],
        'agent-support' => [
            'support.tickets.creer',
            'support.tickets.voir_tous',
            'support.tickets.gerer',
        ],
        'employe' => [
            'rh.conges.demander',
            'presence.pointer',
            'achats.demandes.creer',
            'support.tickets.creer',
        ],
    ],

];
