<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/dashboard.html.twig */
class __TwigTemplate_906c655f64e27fc08a9801ed6999d370 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'page_title' => [$this, 'block_page_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "admin/base_admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $this->parent = $this->load("admin/base_admin.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Tableau de bord";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "page_title"));

        yield "📊 Tableau de bord";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "
";
        // line 8
        yield "<div class=\"stat-grid fade-in-up\">
    <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\" class=\"stat-card\">
        <div class=\"num\" style=\"color:#7c3aed;\">";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 10, $this->source); })()), "users", [], "any", false, false, false, 10), "html", null, true);
        yield "</div>
        <div class=\"lbl\">👥 Utilisateurs</div>
    </a>
    <a href=\"";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_articles");
        yield "\" class=\"stat-card\">
        <div class=\"num\">";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 14, $this->source); })()), "articles", [], "any", false, false, false, 14), "html", null, true);
        yield "</div>
        <div class=\"lbl\">📰 Articles</div>
    </a>
    <a href=\"";
        // line 17
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_exercises");
        yield "\" class=\"stat-card\" style=\"border-color:var(--yellow-primary);\">
        <div class=\"num\" style=\"color:var(--yellow-dark);\">";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 18, $this->source); })()), "exercices", [], "any", false, false, false, 18), "html", null, true);
        yield "</div>
        <div class=\"lbl\">🧘 Exercices</div>
    </a>
    <a href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotions");
        yield "\" class=\"stat-card\" style=\"border-color:#e91e63;\">
        <div class=\"num\" style=\"color:#e91e63;\">";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 22, $this->source); })()), "emotions", [], "any", false, false, false, 22), "html", null, true);
        yield "</div>
        <div class=\"lbl\">💭 Émotions</div>
    </a>
    <a href=\"";
        // line 25
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_diagnostic");
        yield "\" class=\"stat-card\" style=\"border-color:#2196f3;\">
        <div class=\"num\" style=\"color:#2196f3;\">";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 26, $this->source); })()), "resultats", [], "any", false, false, false, 26), "html", null, true);
        yield "</div>
        <div class=\"lbl\">🔬 Paliers résultats</div>
    </a>
    <div class=\"stat-card\" style=\"border-color:#4caf50;\">
        <div class=\"num\" style=\"color:#4caf50;\">";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 30, $this->source); })()), "bilans", [], "any", false, false, false, 30), "html", null, true);
        yield "</div>
        <div class=\"lbl\">📋 Bilans réalisés</div>
    </div>
</div>

";
        // line 36
        yield "<div style=\"display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;\" class=\"fade-in-up\">

    ";
        // line 39
        yield "    <div>
        <div style=\"display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;\">
            <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);\">👥 Derniers inscrits</h2>
            <a href=\"";
        // line 42
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\" style=\"font-size:.8rem;color:var(--green-primary);\">Voir tout →</a>
        </div>
        <div class=\"admin-table-wrap\">
            <table class=\"admin-table\">
                <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th></tr></thead>
                <tbody>
                ";
        // line 48
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latestUsers"]) || array_key_exists("latestUsers", $context) ? $context["latestUsers"] : (function () { throw new RuntimeError('Variable "latestUsers" does not exist.', 48, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
            // line 49
            yield "                <tr>
                    <td><strong>";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "fullName", [], "any", false, false, false, 50), "html", null, true);
            yield "</strong></td>
                    <td style=\"font-size:.8rem;color:var(--text-muted);\">";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 51), "html", null, true);
            yield "</td>
                    <td>
                        <span class=\"badge ";
            // line 53
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isAdmin", [], "any", false, false, false, 53)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-admin";
            } else {
                yield "badge-info";
            }
            yield "\">
                            ";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["user"], "role", [], "any", false, false, false, 54), "libelle", [], "any", false, false, false, 54), "html", null, true);
            yield "
                        </span>
                    </td>
                    <td>
                        <span class=\"badge ";
            // line 58
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-success";
            } else {
                yield "badge-danger";
            }
            yield "\">
                            ";
            // line 59
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["user"], "isEstActif", [], "any", false, false, false, 59)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Actif") : ("Inactif"));
            yield "
                        </span>
                    </td>
                </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 63
        if (!$context['_iterated']) {
            // line 64
            yield "                <tr><td colspan=\"4\" style=\"text-align:center;color:var(--text-muted);padding:1.5rem;\">Aucun utilisateur.</td></tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['user'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 66
        yield "                </tbody>
            </table>
        </div>
    </div>

    ";
        // line 72
        yield "    <div>
        <div style=\"display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;\">
            <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);\">📰 Derniers articles</h2>
            <a href=\"";
        // line 75
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_articles");
        yield "\" style=\"font-size:.8rem;color:var(--green-primary);\">Voir tout →</a>
        </div>
        <div class=\"admin-table-wrap\">
            <table class=\"admin-table\">
                <thead><tr><th>Titre</th><th>Catégorie</th><th>Statut</th></tr></thead>
                <tbody>
                ";
        // line 81
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latestArticles"]) || array_key_exists("latestArticles", $context) ? $context["latestArticles"] : (function () { throw new RuntimeError('Variable "latestArticles" does not exist.', 81, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
            // line 82
            yield "                <tr>
                    <td>
                        <a href=\"";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_article_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "id", [], "any", false, false, false, 84)]), "html", null, true);
            yield "\"
                           style=\"font-weight:600;color:var(--green-primary);\">
                            ";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["article"], "titre", [], "any", false, false, false, 86), 0, 40), "html", null, true);
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["article"], "titre", [], "any", false, false, false, 86)) > 40)) {
                yield "…";
            }
            // line 87
            yield "                        </a>
                    </td>
                    <td style=\"font-size:.8rem;\">";
            // line 89
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 89)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 89), "libelle", [], "any", false, false, false, 89), "html", null, true)) : ("–"));
            yield "</td>
                    <td>
                        <span class=\"badge ";
            // line 91
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "isPublished", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-success";
            } else {
                yield "badge-warning";
            }
            yield "\">
                            ";
            // line 92
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "isPublished", [], "any", false, false, false, 92)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Publié") : ("Brouillon"));
            yield "
                        </span>
                        ";
            // line 94
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "isFeatured", [], "any", false, false, false, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 95
                yield "                            <span class=\"badge badge-warning\">⭐ Une</span>
                        ";
            }
            // line 97
            yield "                    </td>
                </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 99
        if (!$context['_iterated']) {
            // line 100
            yield "                <tr><td colspan=\"3\" style=\"text-align:center;color:var(--text-muted);padding:1.5rem;\">Aucun article.</td></tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['article'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 102
        yield "                </tbody>
            </table>
        </div>
    </div>

</div>

";
        // line 110
        yield "<div style=\"margin-top:1.5rem;\" class=\"fade-in-up\">
    <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);margin-bottom:.75rem;\">⚡ Actions rapides</h2>
    <div style=\"display:flex;gap:.75rem;flex-wrap:wrap;\">
        <a href=\"";
        // line 113
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_article_new");
        yield "\"   class=\"btn btn-primary\">+ Nouvel article</a>
        <a href=\"";
        // line 114
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_exercise_new");
        yield "\"  class=\"btn btn-primary\">+ Nouvel exercice</a>
        <a href=\"";
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_new");
        yield "\"   class=\"btn btn-yellow\">+ Nouvelle émotion</a>
        <a href=\"";
        // line 116
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_user_new");
        yield "\"      class=\"btn btn-outline\">+ Nouvel utilisateur</a>
        <a href=\"";
        // line 117
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_resultat_new");
        yield "\"  class=\"btn btn-outline\">+ Nouveau palier</a>
    </div>
</div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/dashboard.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  378 => 117,  374 => 116,  370 => 115,  366 => 114,  362 => 113,  357 => 110,  348 => 102,  341 => 100,  339 => 99,  333 => 97,  329 => 95,  327 => 94,  322 => 92,  314 => 91,  309 => 89,  305 => 87,  300 => 86,  295 => 84,  291 => 82,  286 => 81,  277 => 75,  272 => 72,  265 => 66,  258 => 64,  256 => 63,  247 => 59,  239 => 58,  232 => 54,  224 => 53,  219 => 51,  215 => 50,  212 => 49,  207 => 48,  198 => 42,  193 => 39,  189 => 36,  181 => 30,  174 => 26,  170 => 25,  164 => 22,  160 => 21,  154 => 18,  150 => 17,  144 => 14,  140 => 13,  134 => 10,  130 => 9,  127 => 8,  124 => 6,  111 => 5,  88 => 3,  65 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}
{% block title %}Tableau de bord{% endblock %}
{% block page_title %}📊 Tableau de bord{% endblock %}

{% block body %}

{# ── Statistiques ─────────────────────────────────────────── #}
<div class=\"stat-grid fade-in-up\">
    <a href=\"{{ path('app_admin_users') }}\" class=\"stat-card\">
        <div class=\"num\" style=\"color:#7c3aed;\">{{ stats.users }}</div>
        <div class=\"lbl\">👥 Utilisateurs</div>
    </a>
    <a href=\"{{ path('app_admin_articles') }}\" class=\"stat-card\">
        <div class=\"num\">{{ stats.articles }}</div>
        <div class=\"lbl\">📰 Articles</div>
    </a>
    <a href=\"{{ path('app_admin_exercises') }}\" class=\"stat-card\" style=\"border-color:var(--yellow-primary);\">
        <div class=\"num\" style=\"color:var(--yellow-dark);\">{{ stats.exercices }}</div>
        <div class=\"lbl\">🧘 Exercices</div>
    </a>
    <a href=\"{{ path('app_admin_emotions') }}\" class=\"stat-card\" style=\"border-color:#e91e63;\">
        <div class=\"num\" style=\"color:#e91e63;\">{{ stats.emotions }}</div>
        <div class=\"lbl\">💭 Émotions</div>
    </a>
    <a href=\"{{ path('app_admin_diagnostic') }}\" class=\"stat-card\" style=\"border-color:#2196f3;\">
        <div class=\"num\" style=\"color:#2196f3;\">{{ stats.resultats }}</div>
        <div class=\"lbl\">🔬 Paliers résultats</div>
    </a>
    <div class=\"stat-card\" style=\"border-color:#4caf50;\">
        <div class=\"num\" style=\"color:#4caf50;\">{{ stats.bilans }}</div>
        <div class=\"lbl\">📋 Bilans réalisés</div>
    </div>
</div>

{# ── Contenu en deux colonnes ─────────────────────────────── #}
<div style=\"display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;\" class=\"fade-in-up\">

    {# Derniers utilisateurs #}
    <div>
        <div style=\"display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;\">
            <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);\">👥 Derniers inscrits</h2>
            <a href=\"{{ path('app_admin_users') }}\" style=\"font-size:.8rem;color:var(--green-primary);\">Voir tout →</a>
        </div>
        <div class=\"admin-table-wrap\">
            <table class=\"admin-table\">
                <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th></tr></thead>
                <tbody>
                {% for user in latestUsers %}
                <tr>
                    <td><strong>{{ user.fullName }}</strong></td>
                    <td style=\"font-size:.8rem;color:var(--text-muted);\">{{ user.email }}</td>
                    <td>
                        <span class=\"badge {% if user.isAdmin %}badge-admin{% else %}badge-info{% endif %}\">
                            {{ user.role.libelle }}
                        </span>
                    </td>
                    <td>
                        <span class=\"badge {% if user.isEstActif %}badge-success{% else %}badge-danger{% endif %}\">
                            {{ user.isEstActif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                </tr>
                {% else %}
                <tr><td colspan=\"4\" style=\"text-align:center;color:var(--text-muted);padding:1.5rem;\">Aucun utilisateur.</td></tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>

    {# Derniers articles #}
    <div>
        <div style=\"display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;\">
            <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);\">📰 Derniers articles</h2>
            <a href=\"{{ path('app_admin_articles') }}\" style=\"font-size:.8rem;color:var(--green-primary);\">Voir tout →</a>
        </div>
        <div class=\"admin-table-wrap\">
            <table class=\"admin-table\">
                <thead><tr><th>Titre</th><th>Catégorie</th><th>Statut</th></tr></thead>
                <tbody>
                {% for article in latestArticles %}
                <tr>
                    <td>
                        <a href=\"{{ path('app_admin_article_edit', {id: article.id}) }}\"
                           style=\"font-weight:600;color:var(--green-primary);\">
                            {{ article.titre|slice(0,40) }}{% if article.titre|length > 40 %}…{% endif %}
                        </a>
                    </td>
                    <td style=\"font-size:.8rem;\">{{ article.category ? article.category.libelle : '–' }}</td>
                    <td>
                        <span class=\"badge {% if article.isPublished %}badge-success{% else %}badge-warning{% endif %}\">
                            {{ article.isPublished ? 'Publié' : 'Brouillon' }}
                        </span>
                        {% if article.isFeatured %}
                            <span class=\"badge badge-warning\">⭐ Une</span>
                        {% endif %}
                    </td>
                </tr>
                {% else %}
                <tr><td colspan=\"3\" style=\"text-align:center;color:var(--text-muted);padding:1.5rem;\">Aucun article.</td></tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>

</div>

{# ── Raccourcis actions rapides ────────────────────────────── #}
<div style=\"margin-top:1.5rem;\" class=\"fade-in-up\">
    <h2 style=\"font-size:1rem;font-weight:900;color:var(--green-dark);margin-bottom:.75rem;\">⚡ Actions rapides</h2>
    <div style=\"display:flex;gap:.75rem;flex-wrap:wrap;\">
        <a href=\"{{ path('app_admin_article_new') }}\"   class=\"btn btn-primary\">+ Nouvel article</a>
        <a href=\"{{ path('app_admin_exercise_new') }}\"  class=\"btn btn-primary\">+ Nouvel exercice</a>
        <a href=\"{{ path('app_admin_emotion_new') }}\"   class=\"btn btn-yellow\">+ Nouvelle émotion</a>
        <a href=\"{{ path('app_admin_user_new') }}\"      class=\"btn btn-outline\">+ Nouvel utilisateur</a>
        <a href=\"{{ path('app_admin_resultat_new') }}\"  class=\"btn btn-outline\">+ Nouveau palier</a>
    </div>
</div>

{% endblock %}
", "admin/dashboard.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\dashboard.html.twig");
    }
}
