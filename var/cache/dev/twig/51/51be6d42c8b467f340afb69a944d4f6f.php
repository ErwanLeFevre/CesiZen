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

/* admin/exercises/index.html.twig */
class __TwigTemplate_ce69943bf6dd09693291f159c6024ae4 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/exercises/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/exercises/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "Exercices – Admin CESIZen";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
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

        // line 5
        yield "<div class=\"container\" style=\"padding-top:1.5rem;\">
    <div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;\">
        <div>
            <a href=\"";
        // line 8
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" style=\"font-size:.8rem;color:var(--text-muted);\">← Dashboard</a>
            <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-top:.25rem;\">🧘 Gestion des exercices</h1>
        </div>
        <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_exercise_new");
        yield "\" class=\"btn btn-primary\">+ Nouvel exercice</a>
    </div>

    <div style=\"background:white;border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);overflow:hidden;\" class=\"fade-in-up\">
        <table style=\"width:100%;border-collapse:collapse;\">
            <thead>
                <tr style=\"background:var(--green-mint);\">
                    <th style=\"text-align:left;padding:.7rem 1.25rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Titre</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Type</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Durée</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Publié</th>
                    <th style=\"text-align:right;padding:.7rem 1.25rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 26
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["exercises"]) || array_key_exists("exercises", $context) ? $context["exercises"] : (function () { throw new RuntimeError('Variable "exercises" does not exist.', 26, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["exercise"]) {
            // line 27
            yield "            <tr style=\"border-top:1px solid var(--border-color);\">
                <td style=\"padding:.75rem 1.25rem;font-weight:600;font-size:.875rem;\">";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "title", [], "any", false, false, false, 28), 0, 50), "html", null, true);
            yield "</td>
                <td style=\"text-align:center;padding:.75rem;\"><span class=\"exercise-type-badge\">";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "typeLabel", [], "any", false, false, false, 29), "html", null, true);
            yield "</span></td>
                <td style=\"text-align:center;padding:.75rem;font-size:.875rem;\">";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "durationMinutes", [], "any", false, false, false, 30), "html", null, true);
            yield " min</td>
                <td style=\"text-align:center;padding:.75rem;\">";
            // line 31
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "isPublished", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✅") : ("⏸"));
            yield "</td>
                <td style=\"text-align:right;padding:.75rem 1.25rem;white-space:nowrap;\">
                    <a href=\"";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercise_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "slug", [], "any", false, false, false, 33)]), "html", null, true);
            yield "\"
                       style=\"font-size:.8rem;color:var(--text-muted);font-weight:700;margin-right:.75rem;\">👁 Voir</a>
                    <a href=\"";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_exercise_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "id", [], "any", false, false, false, 35)]), "html", null, true);
            yield "\"
                       style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;\">✏️ Modifier</a>
                </td>
            </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 39
        if (!$context['_iterated']) {
            // line 40
            yield "            <tr><td colspan=\"5\" style=\"padding:2rem;text-align:center;color:var(--text-muted);\">Aucun exercice.</td></tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['exercise'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 42
        yield "            </tbody>
        </table>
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
        return "admin/exercises/index.html.twig";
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
        return array (  177 => 42,  170 => 40,  168 => 39,  159 => 35,  154 => 33,  149 => 31,  145 => 30,  141 => 29,  137 => 28,  134 => 27,  129 => 26,  111 => 11,  105 => 8,  100 => 5,  87 => 4,  64 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}Exercices – Admin CESIZen{% endblock %}

{% block body %}
<div class=\"container\" style=\"padding-top:1.5rem;\">
    <div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;\">
        <div>
            <a href=\"{{ path('app_admin_dashboard') }}\" style=\"font-size:.8rem;color:var(--text-muted);\">← Dashboard</a>
            <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-top:.25rem;\">🧘 Gestion des exercices</h1>
        </div>
        <a href=\"{{ path('app_admin_exercise_new') }}\" class=\"btn btn-primary\">+ Nouvel exercice</a>
    </div>

    <div style=\"background:white;border-radius:var(--radius-lg);box-shadow:var(--shadow-sm);overflow:hidden;\" class=\"fade-in-up\">
        <table style=\"width:100%;border-collapse:collapse;\">
            <thead>
                <tr style=\"background:var(--green-mint);\">
                    <th style=\"text-align:left;padding:.7rem 1.25rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Titre</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Type</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Durée</th>
                    <th style=\"text-align:center;padding:.7rem .75rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Publié</th>
                    <th style=\"text-align:right;padding:.7rem 1.25rem;font-size:.8rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;\">Actions</th>
                </tr>
            </thead>
            <tbody>
            {% for exercise in exercises %}
            <tr style=\"border-top:1px solid var(--border-color);\">
                <td style=\"padding:.75rem 1.25rem;font-weight:600;font-size:.875rem;\">{{ exercise.title|slice(0,50) }}</td>
                <td style=\"text-align:center;padding:.75rem;\"><span class=\"exercise-type-badge\">{{ exercise.typeLabel }}</span></td>
                <td style=\"text-align:center;padding:.75rem;font-size:.875rem;\">{{ exercise.durationMinutes }} min</td>
                <td style=\"text-align:center;padding:.75rem;\">{{ exercise.isPublished ? '✅' : '⏸' }}</td>
                <td style=\"text-align:right;padding:.75rem 1.25rem;white-space:nowrap;\">
                    <a href=\"{{ path('app_exercise_show', {slug: exercise.slug}) }}\"
                       style=\"font-size:.8rem;color:var(--text-muted);font-weight:700;margin-right:.75rem;\">👁 Voir</a>
                    <a href=\"{{ path('app_admin_exercise_edit', {id: exercise.id}) }}\"
                       style=\"font-size:.8rem;color:var(--green-primary);font-weight:700;\">✏️ Modifier</a>
                </td>
            </tr>
            {% else %}
            <tr><td colspan=\"5\" style=\"padding:2rem;text-align:center;color:var(--text-muted);\">Aucun exercice.</td></tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
{% endblock %}
", "admin/exercises/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\exercises\\index.html.twig");
    }
}
