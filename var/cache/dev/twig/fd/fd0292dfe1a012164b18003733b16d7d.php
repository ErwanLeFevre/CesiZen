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

/* admin/_sidebar.html.twig */
class __TwigTemplate_7eaea4879740430c6f2d9151322fc639 extends Template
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

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/_sidebar.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/_sidebar.html.twig"));

        // line 2
        yield "<aside class=\"admin-sidebar\">
    <div class=\"admin-sidebar-logo\">
        <span style=\"color:var(--green-primary);font-weight:900;font-size:1.2rem;\">CESI</span><span style=\"color:var(--yellow-primary);font-weight:900;font-size:1.2rem;\">ZEN</span>
        <span style=\"display:block;font-size:.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;\">Administration</span>
    </div>

    <nav class=\"admin-nav\">
        <div class=\"admin-nav-section\">Tableau de bord</div>
        <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\"
           class=\"admin-nav-link ";
        // line 11
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 11, $this->source); })()), "request", [], "any", false, false, false, 11), "attributes", [], "any", false, false, false, 11), "get", ["_route"], "method", false, false, false, 11) == "app_admin_dashboard")) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">📊</span> Vue d'ensemble
        </a>

        <div class=\"admin-nav-section\">Contenu</div>
        <a href=\"";
        // line 16
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_articles");
        yield "\"
           class=\"admin-nav-link ";
        // line 17
        if (CoreExtension::inFilter("article", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "attributes", [], "any", false, false, false, 17), "get", ["_route"], "method", false, false, false, 17))) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">📰</span> Articles
        </a>
        <a href=\"";
        // line 20
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_exercises");
        yield "\"
           class=\"admin-nav-link ";
        // line 21
        if (CoreExtension::inFilter("exercise", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "request", [], "any", false, false, false, 21), "attributes", [], "any", false, false, false, 21), "get", ["_route"], "method", false, false, false, 21))) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">🧘</span> Activités de détente
        </a>

        <div class=\"admin-nav-section\">Santé mentale</div>
        <a href=\"";
        // line 26
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotions");
        yield "\"
           class=\"admin-nav-link ";
        // line 27
        if (CoreExtension::inFilter("emotion", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 27, $this->source); })()), "request", [], "any", false, false, false, 27), "attributes", [], "any", false, false, false, 27), "get", ["_route"], "method", false, false, false, 27))) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">💭</span> Tracker d'émotions
        </a>
        <a href=\"";
        // line 30
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_diagnostic");
        yield "\"
           class=\"admin-nav-link ";
        // line 31
        if (((CoreExtension::inFilter("diagnostic", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 31, $this->source); })()), "request", [], "any", false, false, false, 31), "attributes", [], "any", false, false, false, 31), "get", ["_route"], "method", false, false, false, 31)) || CoreExtension::inFilter("resultat", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 31, $this->source); })()), "request", [], "any", false, false, false, 31), "attributes", [], "any", false, false, false, 31), "get", ["_route"], "method", false, false, false, 31))) || CoreExtension::inFilter("evenement", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 31, $this->source); })()), "request", [], "any", false, false, false, 31), "attributes", [], "any", false, false, false, 31), "get", ["_route"], "method", false, false, false, 31)))) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">🔬</span> Diagnostic & Points
        </a>

        <div class=\"admin-nav-section\">Utilisateurs</div>
        <a href=\"";
        // line 36
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\"
           class=\"admin-nav-link ";
        // line 37
        if (CoreExtension::inFilter("user", CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 37, $this->source); })()), "request", [], "any", false, false, false, 37), "attributes", [], "any", false, false, false, 37), "get", ["_route"], "method", false, false, false, 37))) {
            yield "active";
        }
        yield "\">
            <span class=\"admin-nav-icon\">👥</span> Comptes utilisateurs
        </a>

        <div class=\"admin-nav-section\" style=\"margin-top:auto;\"></div>
        <a href=\"";
        // line 42
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\" class=\"admin-nav-link\">
            <span class=\"admin-nav-icon\">🌐</span> Voir le site
        </a>
        <a href=\"";
        // line 45
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" class=\"admin-nav-link\" style=\"color:#e53935;\">
            <span class=\"admin-nav-icon\">🚪</span> Déconnexion
        </a>
    </nav>
</aside>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/_sidebar.html.twig";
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
        return array (  144 => 45,  138 => 42,  128 => 37,  124 => 36,  114 => 31,  110 => 30,  102 => 27,  98 => 26,  88 => 21,  84 => 20,  76 => 17,  72 => 16,  62 => 11,  58 => 10,  48 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/admin/_sidebar.html.twig #}
<aside class=\"admin-sidebar\">
    <div class=\"admin-sidebar-logo\">
        <span style=\"color:var(--green-primary);font-weight:900;font-size:1.2rem;\">CESI</span><span style=\"color:var(--yellow-primary);font-weight:900;font-size:1.2rem;\">ZEN</span>
        <span style=\"display:block;font-size:.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;\">Administration</span>
    </div>

    <nav class=\"admin-nav\">
        <div class=\"admin-nav-section\">Tableau de bord</div>
        <a href=\"{{ path('app_admin_dashboard') }}\"
           class=\"admin-nav-link {% if app.request.attributes.get('_route') == 'app_admin_dashboard' %}active{% endif %}\">
            <span class=\"admin-nav-icon\">📊</span> Vue d'ensemble
        </a>

        <div class=\"admin-nav-section\">Contenu</div>
        <a href=\"{{ path('app_admin_articles') }}\"
           class=\"admin-nav-link {% if 'article' in app.request.attributes.get('_route') %}active{% endif %}\">
            <span class=\"admin-nav-icon\">📰</span> Articles
        </a>
        <a href=\"{{ path('app_admin_exercises') }}\"
           class=\"admin-nav-link {% if 'exercise' in app.request.attributes.get('_route') %}active{% endif %}\">
            <span class=\"admin-nav-icon\">🧘</span> Activités de détente
        </a>

        <div class=\"admin-nav-section\">Santé mentale</div>
        <a href=\"{{ path('app_admin_emotions') }}\"
           class=\"admin-nav-link {% if 'emotion' in app.request.attributes.get('_route') %}active{% endif %}\">
            <span class=\"admin-nav-icon\">💭</span> Tracker d'émotions
        </a>
        <a href=\"{{ path('app_admin_diagnostic') }}\"
           class=\"admin-nav-link {% if 'diagnostic' in app.request.attributes.get('_route') or 'resultat' in app.request.attributes.get('_route') or 'evenement' in app.request.attributes.get('_route') %}active{% endif %}\">
            <span class=\"admin-nav-icon\">🔬</span> Diagnostic & Points
        </a>

        <div class=\"admin-nav-section\">Utilisateurs</div>
        <a href=\"{{ path('app_admin_users') }}\"
           class=\"admin-nav-link {% if 'user' in app.request.attributes.get('_route') %}active{% endif %}\">
            <span class=\"admin-nav-icon\">👥</span> Comptes utilisateurs
        </a>

        <div class=\"admin-nav-section\" style=\"margin-top:auto;\"></div>
        <a href=\"{{ path('app_home') }}\" class=\"admin-nav-link\">
            <span class=\"admin-nav-icon\">🌐</span> Voir le site
        </a>
        <a href=\"{{ path('app_logout') }}\" class=\"admin-nav-link\" style=\"color:#e53935;\">
            <span class=\"admin-nav-icon\">🚪</span> Déconnexion
        </a>
    </nav>
</aside>
", "admin/_sidebar.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\_sidebar.html.twig");
    }
}
