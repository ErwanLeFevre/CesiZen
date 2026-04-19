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

/* admin/articles/form.html.twig */
class __TwigTemplate_c5ea18d47b90aea9b41d5cdf8c26fe8f extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/articles/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/articles/form.html.twig"));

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

        yield (((($tmp = (isset($context["isNew"]) || array_key_exists("isNew", $context) ? $context["isNew"] : (function () { throw new RuntimeError('Variable "isNew" does not exist.', 2, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Nouvel article") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(("Modifier " . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 2, $this->source); })()), "title", [], "any", false, false, false, 2)), "html", null, true)));
        yield " – Admin";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 5
        yield "<style>
.admin-form-wrap { max-width:780px; margin:0 auto; padding-top:1.5rem; }
.form-section { background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-sm); padding:1.5rem; margin-bottom:1.25rem; }
.form-section h3 { font-weight:800; color:var(--green-dark); font-size:1rem; margin-bottom:1.25rem; padding-bottom:.6rem; border-bottom:2px solid var(--border-color); }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
@media(max-width:560px) { .form-row { grid-template-columns:1fr; } }
.form-check-group { display:flex; gap:1.5rem; flex-wrap:wrap; margin-top:.25rem; }
.form-check-item { display:flex; align-items:center; gap:.5rem; cursor:pointer; }
.form-check-item input { accent-color:var(--green-primary); width:18px; height:18px; cursor:pointer; }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 17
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

        // line 18
        yield "<div class=\"admin-form-wrap\">
    <div style=\"margin-bottom:1.25rem;\">
        <a href=\"";
        // line 20
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_articles");
        yield "\" style=\"font-size:.8rem;color:var(--text-muted);\">← Tous les articles</a>
        <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-top:.25rem;\">
            ";
        // line 22
        yield (((($tmp = (isset($context["isNew"]) || array_key_exists("isNew", $context) ? $context["isNew"] : (function () { throw new RuntimeError('Variable "isNew" does not exist.', 22, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("➕ Nouvel article") : ("✏️ Modifier l'article"));
        yield "
        </h1>
    </div>

    ";
        // line 26
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

    <div class=\"form-section fade-in-up\">
        <h3>📝 Informations principales</h3>
        <div class=\"form-group\">
            ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "title", [], "any", false, false, false, 31), 'label');
        yield "
            ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "title", [], "any", false, false, false, 32), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de l'article"]]);
        yield "
            ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 33, $this->source); })()), "title", [], "any", false, false, false, 33), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 36, $this->source); })()), "excerpt", [], "any", false, false, false, 36), 'label');
        yield "
            ";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 37, $this->source); })()), "excerpt", [], "any", false, false, false, 37), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Résumé court affiché dans les listes (2–3 phrases)"]]);
        yield "
            ";
        // line 38
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "excerpt", [], "any", false, false, false, 38), 'errors');
        yield "
        </div>
        <div class=\"form-group\">
            ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "content", [], "any", false, false, false, 41), 'label');
        yield "
            ";
        // line 42
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "content", [], "any", false, false, false, 42), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Contenu complet de l'article…", "rows" => 14]]);
        yield "
            ";
        // line 43
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 43, $this->source); })()), "content", [], "any", false, false, false, 43), 'errors');
        yield "
        </div>
    </div>

    <div class=\"form-section fade-in-up\">
        <h3>🖼️ Média & Catégorie</h3>
        <div class=\"form-row\">
            <div class=\"form-group\">
                ";
        // line 51
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 51, $this->source); })()), "imageUrl", [], "any", false, false, false, 51), 'label');
        yield "
                ";
        // line 52
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 52, $this->source); })()), "imageUrl", [], "any", false, false, false, 52), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "https://…/image.jpg"]]);
        yield "
                ";
        // line 53
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 53, $this->source); })()), "imageUrl", [], "any", false, false, false, 53), 'errors');
        yield "
            </div>
            <div class=\"form-group\">
                ";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), "category", [], "any", false, false, false, 56), 'label');
        yield "
                ";
        // line 57
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 57, $this->source); })()), "category", [], "any", false, false, false, 57), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                ";
        // line 58
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "category", [], "any", false, false, false, 58), 'errors');
        yield "
            </div>
        </div>
        <div class=\"form-group\">
            ";
        // line 62
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 62, $this->source); })()), "readingTimeMinutes", [], "any", false, false, false, 62), 'label');
        yield "
            ";
        // line 63
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 63, $this->source); })()), "readingTimeMinutes", [], "any", false, false, false, 63), 'widget', ["attr" => ["class" => "form-control", "min" => 1, "max" => 60, "style" => "max-width:120px;"]]);
        yield "
            ";
        // line 64
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 64, $this->source); })()), "readingTimeMinutes", [], "any", false, false, false, 64), 'errors');
        yield "
        </div>
    </div>

    <div class=\"form-section fade-in-up\">
        <h3>⚙️ Visibilité</h3>
        <div class=\"form-check-group\">
            <label class=\"form-check-item\">
                ";
        // line 72
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 72, $this->source); })()), "isPublished", [], "any", false, false, false, 72), 'widget');
        yield "
                <span style=\"font-weight:600;\">Publier l'article</span>
            </label>
            <label class=\"form-check-item\">
                ";
        // line 76
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "isFeatured", [], "any", false, false, false, 76), 'widget');
        yield "
                <span style=\"font-weight:600;\">⭐ Mettre à la une</span>
            </label>
        </div>
        ";
        // line 80
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 80, $this->source); })()), "isPublished", [], "any", false, false, false, 80), 'errors');
        yield "
        ";
        // line 81
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 81, $this->source); })()), "isFeatured", [], "any", false, false, false, 81), 'errors');
        yield "
    </div>

    <div style=\"display:flex;gap:.75rem;margin-bottom:2rem;\" class=\"fade-in-up\">
        <button type=\"submit\" class=\"btn btn-primary btn-lg\">";
        // line 85
        yield (((($tmp = (isset($context["isNew"]) || array_key_exists("isNew", $context) ? $context["isNew"] : (function () { throw new RuntimeError('Variable "isNew" does not exist.', 85, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("✅ Créer l'article") : ("💾 Enregistrer les modifications"));
        yield "</button>
        <a href=\"";
        // line 86
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_articles");
        yield "\" class=\"btn btn-outline\">Annuler</a>
    </div>

    ";
        // line 89
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 89, $this->source); })()), 'form_end');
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
        return "admin/articles/form.html.twig";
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
        return array (  290 => 89,  284 => 86,  280 => 85,  273 => 81,  269 => 80,  262 => 76,  255 => 72,  244 => 64,  240 => 63,  236 => 62,  229 => 58,  225 => 57,  221 => 56,  215 => 53,  211 => 52,  207 => 51,  196 => 43,  192 => 42,  188 => 41,  182 => 38,  178 => 37,  174 => 36,  168 => 33,  164 => 32,  160 => 31,  152 => 26,  145 => 22,  140 => 20,  136 => 18,  123 => 17,  102 => 5,  89 => 4,  65 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}{{ isNew ? 'Nouvel article' : 'Modifier ' ~ article.title }} – Admin{% endblock %}

{% block stylesheets %}
<style>
.admin-form-wrap { max-width:780px; margin:0 auto; padding-top:1.5rem; }
.form-section { background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-sm); padding:1.5rem; margin-bottom:1.25rem; }
.form-section h3 { font-weight:800; color:var(--green-dark); font-size:1rem; margin-bottom:1.25rem; padding-bottom:.6rem; border-bottom:2px solid var(--border-color); }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
@media(max-width:560px) { .form-row { grid-template-columns:1fr; } }
.form-check-group { display:flex; gap:1.5rem; flex-wrap:wrap; margin-top:.25rem; }
.form-check-item { display:flex; align-items:center; gap:.5rem; cursor:pointer; }
.form-check-item input { accent-color:var(--green-primary); width:18px; height:18px; cursor:pointer; }
</style>
{% endblock %}

{% block body %}
<div class=\"admin-form-wrap\">
    <div style=\"margin-bottom:1.25rem;\">
        <a href=\"{{ path('app_admin_articles') }}\" style=\"font-size:.8rem;color:var(--text-muted);\">← Tous les articles</a>
        <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-top:.25rem;\">
            {{ isNew ? '➕ Nouvel article' : '✏️ Modifier l\\'article' }}
        </h1>
    </div>

    {{ form_start(form, {'attr': {'novalidate': 'novalidate'}}) }}

    <div class=\"form-section fade-in-up\">
        <h3>📝 Informations principales</h3>
        <div class=\"form-group\">
            {{ form_label(form.title) }}
            {{ form_widget(form.title, {'attr': {'class': 'form-control', 'placeholder': 'Titre de l\\'article'}}) }}
            {{ form_errors(form.title) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(form.excerpt) }}
            {{ form_widget(form.excerpt, {'attr': {'class': 'form-control', 'placeholder': 'Résumé court affiché dans les listes (2–3 phrases)'}}) }}
            {{ form_errors(form.excerpt) }}
        </div>
        <div class=\"form-group\">
            {{ form_label(form.content) }}
            {{ form_widget(form.content, {'attr': {'class': 'form-control', 'placeholder': 'Contenu complet de l\\'article…', 'rows': 14}}) }}
            {{ form_errors(form.content) }}
        </div>
    </div>

    <div class=\"form-section fade-in-up\">
        <h3>🖼️ Média & Catégorie</h3>
        <div class=\"form-row\">
            <div class=\"form-group\">
                {{ form_label(form.imageUrl) }}
                {{ form_widget(form.imageUrl, {'attr': {'class': 'form-control', 'placeholder': 'https://…/image.jpg'}}) }}
                {{ form_errors(form.imageUrl) }}
            </div>
            <div class=\"form-group\">
                {{ form_label(form.category) }}
                {{ form_widget(form.category, {'attr': {'class': 'form-control'}}) }}
                {{ form_errors(form.category) }}
            </div>
        </div>
        <div class=\"form-group\">
            {{ form_label(form.readingTimeMinutes) }}
            {{ form_widget(form.readingTimeMinutes, {'attr': {'class': 'form-control', 'min': 1, 'max': 60, 'style': 'max-width:120px;'}}) }}
            {{ form_errors(form.readingTimeMinutes) }}
        </div>
    </div>

    <div class=\"form-section fade-in-up\">
        <h3>⚙️ Visibilité</h3>
        <div class=\"form-check-group\">
            <label class=\"form-check-item\">
                {{ form_widget(form.isPublished) }}
                <span style=\"font-weight:600;\">Publier l'article</span>
            </label>
            <label class=\"form-check-item\">
                {{ form_widget(form.isFeatured) }}
                <span style=\"font-weight:600;\">⭐ Mettre à la une</span>
            </label>
        </div>
        {{ form_errors(form.isPublished) }}
        {{ form_errors(form.isFeatured) }}
    </div>

    <div style=\"display:flex;gap:.75rem;margin-bottom:2rem;\" class=\"fade-in-up\">
        <button type=\"submit\" class=\"btn btn-primary btn-lg\">{{ isNew ? '✅ Créer l\\'article' : '💾 Enregistrer les modifications' }}</button>
        <a href=\"{{ path('app_admin_articles') }}\" class=\"btn btn-outline\">Annuler</a>
    </div>

    {{ form_end(form) }}
</div>
{% endblock %}
", "admin/articles/form.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\admin\\articles\\form.html.twig");
    }
}
