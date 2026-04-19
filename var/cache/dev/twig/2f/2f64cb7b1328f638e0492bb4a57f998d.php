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

/* admin/emotions/index.html.twig */
class __TwigTemplate_33b7a3567e5816dd42e858003bda2c8b extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/emotions/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/emotions/index.html.twig"));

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

        yield "Tracker d'émotions";
        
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

        yield "💭 Tracker d'émotions";
        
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
        yield "<div class=\"page-header\">
    <h1>💭 Gestion des émotions</h1>
    <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_new");
        yield "\" class=\"btn btn-primary\">+ Nouvelle émotion</a>
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>Emoji</th>
                <th>Libellé</th>
                <th>Couleur</th>
                <th>Points stress</th>
                <th>Statut</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["emotions"]) || array_key_exists("emotions", $context) ? $context["emotions"] : (function () { throw new RuntimeError('Variable "emotions" does not exist.', 24, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["emotion"]) {
            // line 25
            yield "        <tr>
            <td style=\"font-size:1.5rem;text-align:center;\">";
            // line 26
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "emoji", [], "any", true, true, false, 26) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "emoji", [], "any", false, false, false, 26)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "emoji", [], "any", false, false, false, 26), "html", null, true)) : ("💭"));
            yield "</td>
            <td><strong>";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "libelle", [], "any", false, false, false, 27), "html", null, true);
            yield "</strong></td>
            <td>
                <div style=\"display:flex;align-items:center;gap:.5rem;\">
                    <div style=\"width:20px;height:20px;border-radius:50%;background:";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "couleur", [], "any", false, false, false, 30), "html", null, true);
            yield ";border:1px solid var(--border-color);\"></div>
                    <span style=\"font-size:.8rem;color:var(--text-muted);\">";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "couleur", [], "any", false, false, false, 31), "html", null, true);
            yield "</span>
                </div>
            </td>
            <td>
                <span class=\"badge ";
            // line 35
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "pointsStress", [], "any", false, false, false, 35) > 10)) {
                yield "badge-danger";
            } elseif ((CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "pointsStress", [], "any", false, false, false, 35) > 5)) {
                yield "badge-warning";
            } else {
                yield "badge-success";
            }
            yield "\">
                    +";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "pointsStress", [], "any", false, false, false, 36), "html", null, true);
            yield " pts
                </span>
            </td>
            <td>
                <span class=\"badge ";
            // line 40
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "isActive", [], "any", false, false, false, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "badge-success";
            } else {
                yield "badge-danger";
            }
            yield "\">
                    ";
            // line 41
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "isActive", [], "any", false, false, false, 41)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✅ Active") : ("⛔ Inactive"));
            yield "
                </span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "id", [], "any", false, false, false, 45)]), "html", null, true);
            yield "\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_toggle", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "id", [], "any", false, false, false, 49)]), "html", null, true);
            yield "\"
                      style=\"display:inline;\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e07b00;\">
                        ";
            // line 52
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "isActive", [], "any", false, false, false, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("⏸ Désactiver") : ("▶ Activer"));
            yield "
                    </button>
                </form>
                <form method=\"post\" action=\"";
            // line 55
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["emotion"], "id", [], "any", false, false, false, 55)]), "html", null, true);
            yield "\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer cette émotion ?');\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;margin-left:.5rem;\">🗑</button>
                </form>
            </td>
        </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 62
        if (!$context['_iterated']) {
            // line 63
            yield "        <tr>
            <td colspan=\"6\" style=\"text-align:center;padding:2.5rem;color:var(--text-muted);\">
                Aucune émotion définie. <a href=\"";
            // line 65
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_emotion_new");
            yield "\">Créer la première →</a>
            </td>
        </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['emotion'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 69
        yield "        </tbody>
    </table>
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
        return "admin/emotions/index.html.twig";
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
        return array (  255 => 69,  245 => 65,  241 => 63,  239 => 62,  227 => 55,  221 => 52,  215 => 49,  208 => 45,  201 => 41,  193 => 40,  186 => 36,  176 => 35,  169 => 31,  165 => 30,  159 => 27,  155 => 26,  152 => 25,  147 => 24,  128 => 8,  124 => 6,  111 => 5,  88 => 3,  65 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin/base_admin.html.twig' %}
{% block title %}Tracker d'émotions{% endblock %}
{% block page_title %}💭 Tracker d'émotions{% endblock %}

{% block body %}
<div class=\"page-header\">
    <h1>💭 Gestion des émotions</h1>
    <a href=\"{{ path('app_admin_emotion_new') }}\" class=\"btn btn-primary\">+ Nouvelle émotion</a>
</div>

<div class=\"admin-table-wrap fade-in-up\">
    <table class=\"admin-table\">
        <thead>
            <tr>
                <th>Emoji</th>
                <th>Libellé</th>
                <th>Couleur</th>
                <th>Points stress</th>
                <th>Statut</th>
                <th style=\"text-align:right;\">Actions</th>
            </tr>
        </thead>
        <tbody>
        {% for emotion in emotions %}
        <tr>
            <td style=\"font-size:1.5rem;text-align:center;\">{{ emotion.emoji ?? '💭' }}</td>
            <td><strong>{{ emotion.libelle }}</strong></td>
            <td>
                <div style=\"display:flex;align-items:center;gap:.5rem;\">
                    <div style=\"width:20px;height:20px;border-radius:50%;background:{{ emotion.couleur }};border:1px solid var(--border-color);\"></div>
                    <span style=\"font-size:.8rem;color:var(--text-muted);\">{{ emotion.couleur }}</span>
                </div>
            </td>
            <td>
                <span class=\"badge {% if emotion.pointsStress > 10 %}badge-danger{% elseif emotion.pointsStress > 5 %}badge-warning{% else %}badge-success{% endif %}\">
                    +{{ emotion.pointsStress }} pts
                </span>
            </td>
            <td>
                <span class=\"badge {% if emotion.isActive %}badge-success{% else %}badge-danger{% endif %}\">
                    {{ emotion.isActive ? '✅ Active' : '⛔ Inactive' }}
                </span>
            </td>
            <td style=\"text-align:right;white-space:nowrap;\">
                <a href=\"{{ path('app_admin_emotion_edit', {id: emotion.id}) }}\"
                   style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;margin-right:.75rem;\">
                    ✏️ Modifier
                </a>
                <form method=\"post\" action=\"{{ path('app_admin_emotion_toggle', {id: emotion.id}) }}\"
                      style=\"display:inline;\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e07b00;\">
                        {{ emotion.isActive ? '⏸ Désactiver' : '▶ Activer' }}
                    </button>
                </form>
                <form method=\"post\" action=\"{{ path('app_admin_emotion_delete', {id: emotion.id}) }}\"
                      style=\"display:inline;\"
                      onsubmit=\"return confirm('Supprimer cette émotion ?');\">
                    <button type=\"submit\" style=\"background:none;border:none;cursor:pointer;font-size:.8rem;font-weight:700;color:#e53935;margin-left:.5rem;\">🗑</button>
                </form>
            </td>
        </tr>
        {% else %}
        <tr>
            <td colspan=\"6\" style=\"text-align:center;padding:2.5rem;color:var(--text-muted);\">
                Aucune émotion définie. <a href=\"{{ path('app_admin_emotion_new') }}\">Créer la première →</a>
            </td>
        </tr>
        {% endfor %}
        </tbody>
    </table>
</div>
{% endblock %}
", "admin/emotions/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\emotions\\index.html.twig");
    }
}
