<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LetterTemplate;

class LetterTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            // -------------------- Candidature emploi --------------------
            [
                'title' => 'Candidature emploi',
                'type' => 'emploi',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention du Responsable du recrutement
{{entreprise}}
{{adresse_entreprise}}

Objet : Candidature au poste de {{poste}}

Madame, Monsieur,

Actuellement {{situation}}, je souhaite mettre mes compétences en {{domaine}} au service de votre entreprise. C’est pourquoi je vous adresse ma candidature pour le poste de {{poste}} au sein de {{entreprise}}.

Au cours de mes expériences précédentes {{experience}}, j’ai développé des compétences solides en {{competence1}} et {{competence2}}. J’ai également appris à {{competence_comportementale}}, ce qui me permet de m’adapter rapidement et de travailler efficacement en équipe.

Votre entreprise, reconnue pour {{attrait_entreprise}}, représente pour moi l’environnement idéal pour m’épanouir et contribuer à vos projets innovants. Je suis motivé(e), rigoureux(se) et prêt(e) à m’investir pleinement afin d’atteindre les objectifs fixés.

Je me tiens à votre disposition pour un entretien au cours duquel je pourrai vous présenter plus en détail mes compétences et ma motivation.

Je vous prie d’agréer, Madame, Monsieur, l’expression de mes salutations distinguées.

Signature
{{prenom}} {{nom}}"
            ],

            // -------------------- Demande de stage --------------------
            [
                'title' => 'Demande de stage',
                'type' => 'stage',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention de {{entreprise}}
{{adresse_entreprise}}

Objet : Demande de stage de {{duree}}

Madame, Monsieur,

Actuellement étudiant(e) en {{filiere}} à {{ecole}}, je souhaite effectuer un stage de {{duree}} au sein de votre entreprise {{entreprise}}.

Durant mes études et projets académiques, j’ai acquis des compétences en {{competences}} et j’ai pu les mettre en pratique lors de {{experience}}. Ce stage me permettrait de consolider mes acquis et de découvrir le fonctionnement concret de votre secteur d’activité.

Je suis motivé(e), curieux(se) et prêt(e) à m’investir pleinement pour contribuer à vos projets et apprendre de votre expertise.

Je reste à votre disposition pour convenir d’un entretien afin de vous exposer plus en détail ma motivation.

Cordialement,
{{prenom}} {{nom}}"
            ],

            // -------------------- Candidature école --------------------
            [
                'title' => 'Candidature école',
                'type' => 'ecole',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention du Responsable des admissions
{{ecole}}
{{adresse_ecole}}

Objet : Candidature pour intégrer la formation {{filiere}}

Madame, Monsieur,

Je souhaite intégrer votre établissement {{ecole}} en {{filiere}} pour la rentrée {{annee}}.

Mes expériences académiques et personnelles {{experience}} m’ont permis de développer des compétences en {{competences}} et de renforcer ma motivation à exceller dans ce domaine.

Intégrer votre formation représente pour moi une opportunité unique de progresser et de contribuer activement à vos projets pédagogiques.

Je reste à votre disposition pour tout entretien et vous remercie pour l’attention portée à ma candidature.

Veuillez recevoir, Madame, Monsieur, l'expression de mes salutations distinguées.

{{prenom}} {{nom}}"
            ],

            // -------------------- Candidature alternance --------------------
            [
                'title' => 'Candidature alternance',
                'type' => 'alternance',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention de {{entreprise}}
{{adresse_entreprise}}

Objet : Candidature pour une alternance en {{poste}}

Cher(e) {{recruteur}},

Je suis actuellement étudiant(e) en {{filiere}} et je recherche une alternance en {{poste}} à partir de {{date_debut}}.

Au cours de mes études, j’ai acquis des compétences en {{competences}} et participé à {{experience}}, ce qui m’a permis de développer mon sens de l’organisation, mon autonomie et ma capacité à travailler en équipe.

Intégrer votre entreprise me permettrait de mettre en pratique mes connaissances et de contribuer activement à vos projets.

Je me tiens à votre disposition pour un entretien afin de vous présenter ma motivation et mes compétences.

Cordialement,
{{prenom}} {{nom}}"
            ],

            // -------------------- Candidature spontanée --------------------
            [
                'title' => 'Candidature spontanée',
                'type' => 'spontanee',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention de {{entreprise}}
{{adresse_entreprise}}

Objet : Candidature spontanée pour le poste de {{poste}}

Madame, Monsieur,

Je me permets de vous adresser ma candidature spontanée pour un poste de {{poste}} au sein de votre entreprise {{entreprise}}.

Fort(e) de mon expérience {{experience}}, j’ai développé des compétences en {{competences}} et acquis une solide capacité à {{competence_comportementale}}.

Je suis motivé(e) et désireux(se) de contribuer activement à vos projets. Je reste à votre disposition pour un entretien afin de vous exposer ma motivation et mon parcours.

Veuillez agréer, Madame, Monsieur, l’expression de mes salutations distinguées.

{{prenom}} {{nom}}"
            ],

            // -------------------- Projet personnel --------------------
            [
                'title' => 'Projet personnel',
                'type' => 'autre',
                'content' => "{{prenom}} {{nom}}
{{adresse}}
{{telephone}}
{{email}}
{{ville}}, {{date}}

À l’attention de {{entreprise}}
{{adresse_entreprise}}

Objet : Participation au projet {{projet}}

Madame, Monsieur,

Je souhaite vous soumettre ma candidature dans le cadre du projet {{projet}} que vous développez au sein de {{entreprise}}.

Mes compétences en {{competences}} et mon expérience {{experience}} me permettront de contribuer efficacement à la réussite de ce projet.

Je suis motivé(e) et prêt(e) à m’investir pleinement afin d’apporter une réelle valeur ajoutée à votre équipe.

Je reste à votre disposition pour un entretien pour échanger sur ma candidature et mes motivations.

Cordialement,
{{prenom}} {{nom}}"
            ],
        ];

        foreach ($templates as $template) {
            LetterTemplate::firstOrCreate(
                ['title' => $template['title']], // évite doublons
                $template
            );
        }
    }
}
