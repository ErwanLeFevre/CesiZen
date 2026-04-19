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

/* exercise/index.html.twig */
class __TwigTemplate_7be9c0c9e419dd001074d049b5e4b405 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "exercise/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "exercise/index.html.twig"));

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

        yield "Exercices – CESIZen";
        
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
        yield "<div class=\"container\" style=\"padding-top:1.5rem;\">

    <div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;\">
        <h1 style=\"font-size:1.6rem;font-weight:900;color:var(--green-dark);\">🧘 Exercices Bien-être</h1>
        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;\">
            <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
        yield "\"
               class=\"btn ";
        // line 12
        if ((($tmp =  !(isset($context["currentType"]) || array_key_exists("currentType", $context) ? $context["currentType"] : (function () { throw new RuntimeError('Variable "currentType" does not exist.', 12, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "btn-primary";
        } else {
            yield "btn-outline";
        }
        yield "\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">Tous</a>
            ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["types"]) || array_key_exists("types", $context) ? $context["types"] : (function () { throw new RuntimeError('Variable "types" does not exist.', 14, $this->source); })()));
        foreach ($context['_seq'] as $context["typeKey"] => $context["typeLabel"]) {
            // line 15
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises", ["type" => $context["typeKey"]]), "html", null, true);
            yield "\"
               class=\"btn ";
            // line 16
            if (((isset($context["currentType"]) || array_key_exists("currentType", $context) ? $context["currentType"] : (function () { throw new RuntimeError('Variable "currentType" does not exist.', 16, $this->source); })()) == $context["typeKey"])) {
                yield "btn-primary";
            } else {
                yield "btn-outline";
            }
            yield "\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">
               ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["typeLabel"], "html", null, true);
            yield "
            </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['typeKey'], $context['typeLabel'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 21
        yield "        </div>
    </div>

    ";
        // line 24
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["exercises"]) || array_key_exists("exercises", $context) ? $context["exercises"] : (function () { throw new RuntimeError('Variable "exercises" does not exist.', 24, $this->source); })())) > 0)) {
            // line 25
            yield "    <div class=\"card-grid fade-in-up\">
        ";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["exercises"]) || array_key_exists("exercises", $context) ? $context["exercises"] : (function () { throw new RuntimeError('Variable "exercises" does not exist.', 26, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["exercise"]) {
                // line 27
                yield "        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercise_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "slug", [], "any", false, false, false, 27)]), "html", null, true);
                yield "\" style=\"text-decoration:none;\">
            <div class=\"card\">
                ";
                // line 29
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "imageUrl", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 30
                    yield "                    <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "imageUrl", [], "any", false, false, false, 30), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "title", [], "any", false, false, false, 30), "html", null, true);
                    yield "\" class=\"card-img\">
                ";
                } else {
                    // line 32
                    yield "                    <div class=\"card-img-placeholder\">
                        ";
                    // line 33
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "type", [], "any", false, false, false, 33) == "breathing")) {
                        yield "🫁
                        ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 34
$context["exercise"], "type", [], "any", false, false, false, 34) == "meditation")) {
                        yield "🧘
                        ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 35
$context["exercise"], "type", [], "any", false, false, false, 35) == "yoga")) {
                        yield "🌿
                        ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 36
$context["exercise"], "type", [], "any", false, false, false, 36) == "relaxation")) {
                        yield "😌
                        ";
                    } else {
                        // line 37
                        yield "❤️";
                    }
                    // line 38
                    yield "                    </div>
                ";
                }
                // line 40
                yield "                <div class=\"card-body\">
                    <div style=\"display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.5rem;\">
                        <span class=\"exercise-type-badge\">";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "typeLabel", [], "any", false, false, false, 42), "html", null, true);
                yield "</span>
                        <span class=\"difficulty-badge ";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "difficulty", [], "any", false, false, false, 43), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "difficulty", [], "any", false, false, false, 43)), "html", null, true);
                yield "</span>
                    </div>
                    <div class=\"card-title\">";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "title", [], "any", false, false, false, 45), "html", null, true);
                yield "</div>
                    <div class=\"card-excerpt\">";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "description", [], "any", false, false, false, 46), 0, 90), "html", null, true);
                yield "…</div>
                </div>
                <div class=\"card-footer\">
                    <span>⏱ ";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "durationMinutes", [], "any", false, false, false, 49), "html", null, true);
                yield " min</span>
                    <span style=\"color:var(--green-primary);font-weight:700;\">Commencer →</span>
                </div>
            </div>
        </a>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['exercise'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 55
            yield "    </div>
    ";
        } else {
            // line 57
            yield "    <div style=\"text-align:center;padding:4rem;color:var(--text-muted);\">
        <div style=\"font-size:3rem;margin-bottom:1rem;\">🌱</div>
        <p>Aucun exercice disponible pour cette catégorie.</p>
        <a href=\"";
            // line 60
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
            yield "\" class=\"btn btn-outline\" style=\"margin-top:1rem;\">Voir tous les exercices</a>
    </div>
    ";
        }
        // line 63
        yield "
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
        return "exercise/index.html.twig";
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
        return array (  256 => 63,  250 => 60,  245 => 57,  241 => 55,  229 => 49,  223 => 46,  219 => 45,  212 => 43,  208 => 42,  204 => 40,  200 => 38,  197 => 37,  192 => 36,  188 => 35,  184 => 34,  180 => 33,  177 => 32,  169 => 30,  167 => 29,  161 => 27,  157 => 26,  154 => 25,  152 => 24,  147 => 21,  138 => 18,  129 => 16,  124 => 15,  120 => 14,  111 => 12,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Exercices – CESIZen{% endblock %}

{% block body %}
<div class=\"container\" style=\"padding-top:1.5rem;\">

    <div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;\">
        <h1 style=\"font-size:1.6rem;font-weight:900;color:var(--green-dark);\">🧘 Exercices Bien-être</h1>
        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;\">
            <a href=\"{{ path('app_exercises') }}\"
               class=\"btn {% if not currentType %}btn-primary{% else %}btn-outline{% endif %}\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">Tous</a>
            {% for typeKey, typeLabel in types %}
            <a href=\"{{ path('app_exercises', {type: typeKey}) }}\"
               class=\"btn {% if currentType == typeKey %}btn-primary{% else %}btn-outline{% endif %}\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">
               {{ typeLabel }}
            </a>
            {% endfor %}
        </div>
    </div>

    {% if exercises|length > 0 %}
    <div class=\"card-grid fade-in-up\">
        {% for exercise in exercises %}
        <a href=\"{{ path('app_exercise_show', {slug: exercise.slug}) }}\" style=\"text-decoration:none;\">
            <div class=\"card\">
                {% if exercise.imageUrl %}
                    <img src=\"{{ exercise.imageUrl }}\" alt=\"{{ exercise.title }}\" class=\"card-img\">
                {% else %}
                    <div class=\"card-img-placeholder\">
                        {% if exercise.type == 'breathing' %}🫁
                        {% elseif exercise.type == 'meditation' %}🧘
                        {% elseif exercise.type == 'yoga' %}🌿
                        {% elseif exercise.type == 'relaxation' %}😌
                        {% else %}❤️{% endif %}
                    </div>
                {% endif %}
                <div class=\"card-body\">
                    <div style=\"display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:.5rem;\">
                        <span class=\"exercise-type-badge\">{{ exercise.typeLabel }}</span>
                        <span class=\"difficulty-badge {{ exercise.difficulty }}\">{{ exercise.difficulty|capitalize }}</span>
                    </div>
                    <div class=\"card-title\">{{ exercise.title }}</div>
                    <div class=\"card-excerpt\">{{ exercise.description|slice(0,90) }}…</div>
                </div>
                <div class=\"card-footer\">
                    <span>⏱ {{ exercise.durationMinutes }} min</span>
                    <span style=\"color:var(--green-primary);font-weight:700;\">Commencer →</span>
                </div>
            </div>
        </a>
        {% endfor %}
    </div>
    {% else %}
    <div style=\"text-align:center;padding:4rem;color:var(--text-muted);\">
        <div style=\"font-size:3rem;margin-bottom:1rem;\">🌱</div>
        <p>Aucun exercice disponible pour cette catégorie.</p>
        <a href=\"{{ path('app_exercises') }}\" class=\"btn btn-outline\" style=\"margin-top:1rem;\">Voir tous les exercices</a>
    </div>
    {% endif %}

</div>
{% endblock %}
", "exercise/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\exercise\\index.html.twig");
    }
}
