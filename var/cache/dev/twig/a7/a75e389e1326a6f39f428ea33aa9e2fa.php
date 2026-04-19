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

/* article/index.html.twig */
class __TwigTemplate_bcd2d035b425ad9a8cc0950e82520ad0 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "article/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "article/index.html.twig"));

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

        yield "Articles – CESIZen";
        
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
        <h1 style=\"font-size:1.6rem;font-weight:900;color:var(--green-dark);\">📚 Articles Santé Mentale</h1>
        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;\">
            <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles");
        yield "\"
               class=\"btn ";
        // line 12
        if ((($tmp =  !(isset($context["currentCategory"]) || array_key_exists("currentCategory", $context) ? $context["currentCategory"] : (function () { throw new RuntimeError('Variable "currentCategory" does not exist.', 12, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "btn-primary";
        } else {
            yield "btn-outline";
        }
        yield "\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">Tous</a>
            ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 14, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 15
            yield "            <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles", ["categorie" => CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "id", [], "any", false, false, false, 15)]), "html", null, true);
            yield "\"
               class=\"btn ";
            // line 16
            if (((isset($context["currentCategory"]) || array_key_exists("currentCategory", $context) ? $context["currentCategory"] : (function () { throw new RuntimeError('Variable "currentCategory" does not exist.', 16, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["currentCategory"]) || array_key_exists("currentCategory", $context) ? $context["currentCategory"] : (function () { throw new RuntimeError('Variable "currentCategory" does not exist.', 16, $this->source); })()), "id", [], "any", false, false, false, 16) == CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "id", [], "any", false, false, false, 16)))) {
                yield "btn-primary";
            } else {
                yield "btn-outline";
            }
            yield "\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">
               ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "libelle", [], "any", false, false, false, 18), "html", null, true);
            yield "
            </a>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 21
        yield "        </div>
    </div>

    ";
        // line 24
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 24, $this->source); })())) > 0)) {
            // line 25
            yield "    <div class=\"card-grid fade-in-up\">
        ";
            // line 26
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["articles"]) || array_key_exists("articles", $context) ? $context["articles"] : (function () { throw new RuntimeError('Variable "articles" does not exist.', 26, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 27
                yield "        <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_article_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 27)]), "html", null, true);
                yield "\" style=\"text-decoration:none;\">
            <div class=\"card\">
                ";
                // line 29
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 29)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 30
                    yield "                    <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 30), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "titre", [], "any", false, false, false, 30), "html", null, true);
                    yield "\" class=\"card-img\">
                ";
                } else {
                    // line 32
                    yield "                    <div class=\"card-img-placeholder\">📰</div>
                ";
                }
                // line 34
                yield "                <div class=\"card-body\">
                    ";
                // line 35
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 35)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 36
                    yield "                        <div class=\"card-category\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 36), "libelle", [], "any", false, false, false, 36), "html", null, true);
                    yield "</div>
                    ";
                }
                // line 38
                yield "                    <div class=\"card-title\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "titre", [], "any", false, false, false, 38), "html", null, true);
                yield "</div>
                    <div class=\"card-excerpt\">";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["article"], "description", [], "any", false, false, false, 39), 0, 110), "html", null, true);
                yield "…</div>
                </div>
                <div class=\"card-footer\">
                    <span>🕐 ";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "duree", [], "any", false, false, false, 42), "html", null, true);
                yield " min</span>
                    ";
                // line 43
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "datePublication", [], "any", false, false, false, 43)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 44
                    yield "                        <span>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "datePublication", [], "any", false, false, false, 44), "d/m/Y"), "html", null, true);
                    yield "</span>
                    ";
                }
                // line 46
                yield "                </div>
            </div>
        </a>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['article'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 50
            yield "    </div>
    ";
        } else {
            // line 52
            yield "    <div style=\"text-align:center;padding:4rem;color:var(--text-muted);\">
        <div style=\"font-size:3rem;margin-bottom:1rem;\">📭</div>
        <p>Aucun article disponible pour le moment.</p>
    </div>
    ";
        }
        // line 57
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
        return "article/index.html.twig";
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
        return array (  235 => 57,  228 => 52,  224 => 50,  215 => 46,  209 => 44,  207 => 43,  203 => 42,  197 => 39,  192 => 38,  186 => 36,  184 => 35,  181 => 34,  177 => 32,  169 => 30,  167 => 29,  161 => 27,  157 => 26,  154 => 25,  152 => 24,  147 => 21,  138 => 18,  129 => 16,  124 => 15,  120 => 14,  111 => 12,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Articles – CESIZen{% endblock %}

{% block body %}
<div class=\"container\" style=\"padding-top:1.5rem;\">

    <div style=\"display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;\">
        <h1 style=\"font-size:1.6rem;font-weight:900;color:var(--green-dark);\">📚 Articles Santé Mentale</h1>
        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;\">
            <a href=\"{{ path('app_articles') }}\"
               class=\"btn {% if not currentCategory %}btn-primary{% else %}btn-outline{% endif %}\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">Tous</a>
            {% for cat in categories %}
            <a href=\"{{ path('app_articles', {categorie: cat.id}) }}\"
               class=\"btn {% if currentCategory and currentCategory.id == cat.id %}btn-primary{% else %}btn-outline{% endif %}\"
               style=\"font-size:.8rem;padding:.4rem .9rem;\">
               {{ cat.libelle }}
            </a>
            {% endfor %}
        </div>
    </div>

    {% if articles|length > 0 %}
    <div class=\"card-grid fade-in-up\">
        {% for article in articles %}
        <a href=\"{{ path('app_article_show', {slug: article.slug}) }}\" style=\"text-decoration:none;\">
            <div class=\"card\">
                {% if article.imageUrl %}
                    <img src=\"{{ article.imageUrl }}\" alt=\"{{ article.titre }}\" class=\"card-img\">
                {% else %}
                    <div class=\"card-img-placeholder\">📰</div>
                {% endif %}
                <div class=\"card-body\">
                    {% if article.category %}
                        <div class=\"card-category\">{{ article.category.libelle }}</div>
                    {% endif %}
                    <div class=\"card-title\">{{ article.titre }}</div>
                    <div class=\"card-excerpt\">{{ article.description|slice(0,110) }}…</div>
                </div>
                <div class=\"card-footer\">
                    <span>🕐 {{ article.duree }} min</span>
                    {% if article.datePublication %}
                        <span>{{ article.datePublication|date('d/m/Y') }}</span>
                    {% endif %}
                </div>
            </div>
        </a>
        {% endfor %}
    </div>
    {% else %}
    <div style=\"text-align:center;padding:4rem;color:var(--text-muted);\">
        <div style=\"font-size:3rem;margin-bottom:1rem;\">📭</div>
        <p>Aucun article disponible pour le moment.</p>
    </div>
    {% endif %}

</div>
{% endblock %}
", "article/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\article\\index.html.twig");
    }
}
