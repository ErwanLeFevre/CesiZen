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

/* security/login.html.twig */
class __TwigTemplate_541491b8450d7489d9a625dc1ee07105 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Connexion – CESIZen";
        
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
        yield "<div class=\"login-page\">
    <div class=\"login-card fade-in-up\">

        ";
        // line 10
        yield "        <div class=\"login-logo\">
            <svg width=\"70\" height=\"70\" viewBox=\"0 0 60 60\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\" style=\"margin:0 auto .75rem;\">
                <circle cx=\"30\" cy=\"12\" r=\"7\" stroke=\"#4a9b52\" stroke-width=\"2.5\" fill=\"none\"/>
                <path d=\"M14 28 Q30 14 46 28\" stroke=\"#4a9b52\" stroke-width=\"2.5\" fill=\"none\" stroke-linecap=\"round\"/>
                <path d=\"M10 40 Q30 24 50 40\" stroke=\"#e8b800\" stroke-width=\"2.5\" fill=\"none\" stroke-linecap=\"round\"/>
                <path d=\"M16 52 Q30 40 44 52\" stroke=\"#4a9b52\" stroke-width=\"2\" fill=\"none\" stroke-linecap=\"round\"/>
            </svg>
            <span class=\"logo-cesi\">CESI</span>
            <span class=\"logo-zen\">ZEN</span>
            <span class=\"logo-sub\">L'application de votre santé mentale</span>
        </div>

        ";
        // line 23
        yield "        ";
        if ((($tmp = (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 23, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 24
            yield "            <div class=\"flash flash-error\" style=\"margin-bottom:1.25rem;text-align:left;\">
                ⚠️ ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 25, $this->source); })()), "messageKey", [], "any", false, false, false, 25), CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 25, $this->source); })()), "messageData", [], "any", false, false, false, 25), "security"), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 28
        yield "
        ";
        // line 30
        yield "        <form method=\"post\">
            <div class=\"form-group\">
                <label class=\"form-label\" for=\"inputEmail\">Votre Email 📧 :</label>
                <div class=\"login-icon-input\">
                    <span class=\"input-icon\">📧</span>
                    <input type=\"email\"
                           id=\"inputEmail\"
                           name=\"_username\"
                           value=\"";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 38, $this->source); })()), "html", null, true);
        yield "\"
                           class=\"form-control\"
                           placeholder=\"votre@email.fr\"
                           autocomplete=\"email\"
                           required
                           autofocus>
                </div>
            </div>

            <div class=\"form-group\">
                <label class=\"form-label\" for=\"inputPassword\">Votre MDP 🔒 :</label>
                <div class=\"login-icon-input\">
                    <span class=\"input-icon\">🔒</span>
                    <input type=\"password\"
                           id=\"inputPassword\"
                           name=\"_password\"
                           class=\"form-control\"
                           placeholder=\"Votre mot de passe\"
                           autocomplete=\"current-password\"
                           required>
                </div>
            </div>

            <div style=\"display:flex;align-items:center;gap:.5rem;margin-bottom:1.25rem;justify-content:flex-start;\">
                <input type=\"checkbox\" id=\"rememberMe\" name=\"_remember_me\" style=\"accent-color:var(--green-primary);\">
                <label for=\"rememberMe\" style=\"font-size:.875rem;color:var(--text-muted);cursor:pointer;\">Se souvenir de moi</label>
            </div>

            <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">

            <button type=\"submit\" class=\"btn btn-primary btn-full btn-lg\">SE CONNECTER</button>
        </form>

        <div class=\"login-links\">
            <a href=\"#\">Mot de Passe Oublié ?</a>
            <a href=\"";
        // line 73
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\">Créer un Compte</a>
        </div>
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
        return "security/login.html.twig";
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
        return array (  185 => 73,  175 => 66,  144 => 38,  134 => 30,  131 => 28,  125 => 25,  122 => 24,  119 => 23,  105 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Connexion – CESIZen{% endblock %}

{% block body %}
<div class=\"login-page\">
    <div class=\"login-card fade-in-up\">

        {# Logo CESIZen #}
        <div class=\"login-logo\">
            <svg width=\"70\" height=\"70\" viewBox=\"0 0 60 60\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\" style=\"margin:0 auto .75rem;\">
                <circle cx=\"30\" cy=\"12\" r=\"7\" stroke=\"#4a9b52\" stroke-width=\"2.5\" fill=\"none\"/>
                <path d=\"M14 28 Q30 14 46 28\" stroke=\"#4a9b52\" stroke-width=\"2.5\" fill=\"none\" stroke-linecap=\"round\"/>
                <path d=\"M10 40 Q30 24 50 40\" stroke=\"#e8b800\" stroke-width=\"2.5\" fill=\"none\" stroke-linecap=\"round\"/>
                <path d=\"M16 52 Q30 40 44 52\" stroke=\"#4a9b52\" stroke-width=\"2\" fill=\"none\" stroke-linecap=\"round\"/>
            </svg>
            <span class=\"logo-cesi\">CESI</span>
            <span class=\"logo-zen\">ZEN</span>
            <span class=\"logo-sub\">L'application de votre santé mentale</span>
        </div>

        {# Erreur de connexion #}
        {% if error %}
            <div class=\"flash flash-error\" style=\"margin-bottom:1.25rem;text-align:left;\">
                ⚠️ {{ error.messageKey|trans(error.messageData, 'security') }}
            </div>
        {% endif %}

        {# Formulaire de connexion #}
        <form method=\"post\">
            <div class=\"form-group\">
                <label class=\"form-label\" for=\"inputEmail\">Votre Email 📧 :</label>
                <div class=\"login-icon-input\">
                    <span class=\"input-icon\">📧</span>
                    <input type=\"email\"
                           id=\"inputEmail\"
                           name=\"_username\"
                           value=\"{{ last_username }}\"
                           class=\"form-control\"
                           placeholder=\"votre@email.fr\"
                           autocomplete=\"email\"
                           required
                           autofocus>
                </div>
            </div>

            <div class=\"form-group\">
                <label class=\"form-label\" for=\"inputPassword\">Votre MDP 🔒 :</label>
                <div class=\"login-icon-input\">
                    <span class=\"input-icon\">🔒</span>
                    <input type=\"password\"
                           id=\"inputPassword\"
                           name=\"_password\"
                           class=\"form-control\"
                           placeholder=\"Votre mot de passe\"
                           autocomplete=\"current-password\"
                           required>
                </div>
            </div>

            <div style=\"display:flex;align-items:center;gap:.5rem;margin-bottom:1.25rem;justify-content:flex-start;\">
                <input type=\"checkbox\" id=\"rememberMe\" name=\"_remember_me\" style=\"accent-color:var(--green-primary);\">
                <label for=\"rememberMe\" style=\"font-size:.875rem;color:var(--text-muted);cursor:pointer;\">Se souvenir de moi</label>
            </div>

            <input type=\"hidden\" name=\"_csrf_token\" value=\"{{ csrf_token('authenticate') }}\">

            <button type=\"submit\" class=\"btn btn-primary btn-full btn-lg\">SE CONNECTER</button>
        </form>

        <div class=\"login-links\">
            <a href=\"#\">Mot de Passe Oublié ?</a>
            <a href=\"{{ path('app_register') }}\">Créer un Compte</a>
        </div>
    </div>
</div>
{% endblock %}
", "security/login.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\security\\login.html.twig");
    }
}
