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

/* article/show.html.twig */
class __TwigTemplate_1dbb557ff5e1a512e8fa575c3657cb63 extends Template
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
            'meta_description' => [$this, 'block_meta_description'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "article/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "article/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 3, $this->source); })()), "titre", [], "any", false, false, false, 3), "html", null, true);
        yield " – CESIZen";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_meta_description(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "meta_description"));

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 4, $this->source); })()), "description", [], "any", false, false, false, 4), "html", null, true);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 6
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

        // line 7
        yield "<div class=\"container\" style=\"max-width:780px; padding-top:1.5rem;\">

    ";
        // line 10
        yield "    <nav style=\"font-size:.8rem;color:var(--text-muted);margin-bottom:1rem;\">
        <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">Accueil</a> ›
        <a href=\"";
        // line 12
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles");
        yield "\">Articles</a>
        ";
        // line 13
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 13, $this->source); })()), "category", [], "any", false, false, false, 13)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "            › <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles", ["categorie" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 14, $this->source); })()), "category", [], "any", false, false, false, 14), "id", [], "any", false, false, false, 14)]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 14, $this->source); })()), "category", [], "any", false, false, false, 14), "libelle", [], "any", false, false, false, 14), "html", null, true);
            yield "</a>
        ";
        }
        // line 16
        yield "        › <span style=\"color:var(--text-dark);\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 16, $this->source); })()), "titre", [], "any", false, false, false, 16), 0, 40), "html", null, true);
        yield "…</span>
    </nav>

    ";
        // line 20
        yield "    <article class=\"fade-in-up\">
        ";
        // line 21
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 21, $this->source); })()), "imageUrl", [], "any", false, false, false, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 22
            yield "            <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 22, $this->source); })()), "imageUrl", [], "any", false, false, false, 22), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 22, $this->source); })()), "titre", [], "any", false, false, false, 22), "html", null, true);
            yield "\"
                 style=\"width:100%;height:320px;object-fit:cover;border-radius:var(--radius-lg);
                        margin-bottom:1.5rem;box-shadow:var(--shadow-md);\">
        ";
        }
        // line 26
        yield "
        <div style=\"background:white;border-radius:var(--radius-lg);padding:2rem;box-shadow:var(--shadow-sm);\">

            ";
        // line 30
        yield "            <div style=\"display:flex;align-items:center;flex-wrap:wrap;gap:.6rem;margin-bottom:1rem;\">
                ";
        // line 31
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 31, $this->source); })()), "category", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 32
            yield "                    <span style=\"background:var(--green-primary);color:white;
                                 font-size:.75rem;font-weight:700;
                                 padding:.25rem .8rem;border-radius:12px;\">
                        ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 35, $this->source); })()), "category", [], "any", false, false, false, 35), "libelle", [], "any", false, false, false, 35), "html", null, true);
            yield "
                    </span>
                ";
        }
        // line 38
        yield "                ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 38, $this->source); })()), "isFeatured", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "                    <span style=\"background:var(--yellow-primary);color:var(--text-dark);
                                 font-size:.75rem;font-weight:700;
                                 padding:.25rem .8rem;border-radius:12px;\">
                        ✨ À la une
                    </span>
                ";
        }
        // line 45
        yield "                <span style=\"font-size:.8rem;color:var(--text-muted);\">
                    🕐 ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 46, $this->source); })()), "duree", [], "any", false, false, false, 46), "html", null, true);
        yield " min de lecture
                </span>
                ";
        // line 48
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 48, $this->source); })()), "datePublication", [], "any", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "                    <span style=\"font-size:.8rem;color:var(--text-muted);\">
                        📅 ";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 50, $this->source); })()), "datePublication", [], "any", false, false, false, 50), "d/m/Y"), "html", null, true);
            yield "
                    </span>
                ";
        }
        // line 53
        yield "            </div>

            <h1 style=\"font-size:1.75rem;font-weight:900;color:var(--green-dark);
                       line-height:1.3;margin-bottom:.75rem;\">
                ";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 57, $this->source); })()), "titre", [], "any", false, false, false, 57), "html", null, true);
        yield "
            </h1>

            <p style=\"font-size:1rem;color:var(--text-muted);font-style:italic;
                      border-left:4px solid var(--yellow-primary);
                      padding-left:1rem;margin-bottom:1.5rem;\">
                ";
        // line 63
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 63, $this->source); })()), "description", [], "any", false, false, false, 63), "html", null, true);
        yield "
            </p>

            ";
        // line 67
        yield "            <div style=\"line-height:1.8;font-size:.975rem;color:var(--text-dark);\">
                ";
        // line 68
        yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 68, $this->source); })()), "contenu", [], "any", false, false, false, 68), "html", null, true));
        yield "
            </div>

            ";
        // line 72
        yield "            ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 72, $this->source); })()), "auteur", [], "any", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 73
            yield "            <div style=\"display:flex;align-items:center;gap:.75rem;
                        margin-top:2rem;padding-top:1.5rem;
                        border-top:2px solid var(--border-color);\">
                <div style=\"width:44px;height:44px;border-radius:50%;
                             background:var(--green-primary);
                             display:flex;align-items:center;justify-content:center;
                             color:white;font-weight:900;font-size:1.1rem;flex-shrink:0;\">
                    ";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 80, $this->source); })()), "auteur", [], "any", false, false, false, 80), "prenom", [], "any", false, false, false, 80), 0, 1)), "html", null, true);
            yield "
                </div>
                <div>
                    <div style=\"font-weight:700;font-size:.9rem;\">";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 83, $this->source); })()), "auteur", [], "any", false, false, false, 83), "fullName", [], "any", false, false, false, 83), "html", null, true);
            yield "</div>
                    <div style=\"font-size:.8rem;color:var(--text-muted);\">Équipe CESIZen</div>
                </div>
            </div>
            ";
        }
        // line 88
        yield "
            ";
        // line 90
        yield "            ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 90, $this->source); })()), "user", [], "any", false, false, false, 90)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 91
            yield "            <form method=\"post\"
                  action=\"";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_article_toggle_favorite", ["slug" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 92, $this->source); })()), "slug", [], "any", false, false, false, 92)]), "html", null, true);
            yield "\"
                  style=\"margin-top:1.25rem;\">
                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 94
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("favorite-" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["article"]) || array_key_exists("article", $context) ? $context["article"] : (function () { throw new RuntimeError('Variable "article" does not exist.', 94, $this->source); })()), "id", [], "any", false, false, false, 94))), "html", null, true);
            yield "\">
                <button type=\"submit\"
                        class=\"btn btn-outline\"
                        style=\"width:100%;\">
                    🤍 Ajouter aux favoris
                </button>
            </form>
            ";
        }
        // line 102
        yield "
        </div>
    </article>

    ";
        // line 107
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["relatedArticles"]) || array_key_exists("relatedArticles", $context) ? $context["relatedArticles"] : (function () { throw new RuntimeError('Variable "relatedArticles" does not exist.', 107, $this->source); })())) > 0)) {
            // line 108
            yield "    <section style=\"margin-top:2.5rem;\">
        <h2 class=\"section-title\">📖 Articles similaires</h2>
        <div class=\"card-grid\">
            ";
            // line 111
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["relatedArticles"]) || array_key_exists("relatedArticles", $context) ? $context["relatedArticles"] : (function () { throw new RuntimeError('Variable "relatedArticles" does not exist.', 111, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["related"]) {
                // line 112
                yield "            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_article_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["related"], "slug", [], "any", false, false, false, 112)]), "html", null, true);
                yield "\" style=\"text-decoration:none;\">
                <div class=\"card\">
                    ";
                // line 114
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["related"], "imageUrl", [], "any", false, false, false, 114)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 115
                    yield "                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["related"], "imageUrl", [], "any", false, false, false, 115), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["related"], "titre", [], "any", false, false, false, 115), "html", null, true);
                    yield "\" class=\"card-img\">
                    ";
                } else {
                    // line 117
                    yield "                        <div class=\"card-img-placeholder\">📰</div>
                    ";
                }
                // line 119
                yield "                    <div class=\"card-body\">
                        <div class=\"card-title\">";
                // line 120
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["related"], "titre", [], "any", false, false, false, 120), "html", null, true);
                yield "</div>
                        <div class=\"card-excerpt\">";
                // line 121
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["related"], "description", [], "any", false, false, false, 121), 0, 90), "html", null, true);
                yield "…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>🕐 ";
                // line 124
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["related"], "duree", [], "any", false, false, false, 124), "html", null, true);
                yield " min</span>
                        <span style=\"color:var(--green-primary);font-weight:700;\">Lire →</span>
                    </div>
                </div>
            </a>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['related'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 130
            yield "        </div>
    </section>
    ";
        }
        // line 133
        yield "
    <div style=\"text-align:center;margin:2rem 0;\">
        <a href=\"";
        // line 135
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles");
        yield "\" class=\"btn btn-outline\">← Tous les articles</a>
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
        return "article/show.html.twig";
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
        return array (  376 => 135,  372 => 133,  367 => 130,  355 => 124,  349 => 121,  345 => 120,  342 => 119,  338 => 117,  330 => 115,  328 => 114,  322 => 112,  318 => 111,  313 => 108,  310 => 107,  304 => 102,  293 => 94,  288 => 92,  285 => 91,  282 => 90,  279 => 88,  271 => 83,  265 => 80,  256 => 73,  253 => 72,  247 => 68,  244 => 67,  238 => 63,  229 => 57,  223 => 53,  217 => 50,  214 => 49,  212 => 48,  207 => 46,  204 => 45,  196 => 39,  193 => 38,  187 => 35,  182 => 32,  180 => 31,  177 => 30,  172 => 26,  162 => 22,  160 => 21,  157 => 20,  150 => 16,  142 => 14,  140 => 13,  136 => 12,  132 => 11,  129 => 10,  125 => 7,  112 => 6,  89 => 4,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ article.titre }} – CESIZen{% endblock %}
{% block meta_description %}{{ article.description }}{% endblock %}

{% block body %}
<div class=\"container\" style=\"max-width:780px; padding-top:1.5rem;\">

    {# ── Breadcrumb ───────────────────────────────────────── #}
    <nav style=\"font-size:.8rem;color:var(--text-muted);margin-bottom:1rem;\">
        <a href=\"{{ path('app_home') }}\">Accueil</a> ›
        <a href=\"{{ path('app_articles') }}\">Articles</a>
        {% if article.category %}
            › <a href=\"{{ path('app_articles', {categorie: article.category.id}) }}\">{{ article.category.libelle }}</a>
        {% endif %}
        › <span style=\"color:var(--text-dark);\">{{ article.titre|slice(0,40) }}…</span>
    </nav>

    {# ── Article header ───────────────────────────────────── #}
    <article class=\"fade-in-up\">
        {% if article.imageUrl %}
            <img src=\"{{ article.imageUrl }}\" alt=\"{{ article.titre }}\"
                 style=\"width:100%;height:320px;object-fit:cover;border-radius:var(--radius-lg);
                        margin-bottom:1.5rem;box-shadow:var(--shadow-md);\">
        {% endif %}

        <div style=\"background:white;border-radius:var(--radius-lg);padding:2rem;box-shadow:var(--shadow-sm);\">

            {# Badges #}
            <div style=\"display:flex;align-items:center;flex-wrap:wrap;gap:.6rem;margin-bottom:1rem;\">
                {% if article.category %}
                    <span style=\"background:var(--green-primary);color:white;
                                 font-size:.75rem;font-weight:700;
                                 padding:.25rem .8rem;border-radius:12px;\">
                        {{ article.category.libelle }}
                    </span>
                {% endif %}
                {% if article.isFeatured %}
                    <span style=\"background:var(--yellow-primary);color:var(--text-dark);
                                 font-size:.75rem;font-weight:700;
                                 padding:.25rem .8rem;border-radius:12px;\">
                        ✨ À la une
                    </span>
                {% endif %}
                <span style=\"font-size:.8rem;color:var(--text-muted);\">
                    🕐 {{ article.duree }} min de lecture
                </span>
                {% if article.datePublication %}
                    <span style=\"font-size:.8rem;color:var(--text-muted);\">
                        📅 {{ article.datePublication|date('d/m/Y') }}
                    </span>
                {% endif %}
            </div>

            <h1 style=\"font-size:1.75rem;font-weight:900;color:var(--green-dark);
                       line-height:1.3;margin-bottom:.75rem;\">
                {{ article.titre }}
            </h1>

            <p style=\"font-size:1rem;color:var(--text-muted);font-style:italic;
                      border-left:4px solid var(--yellow-primary);
                      padding-left:1rem;margin-bottom:1.5rem;\">
                {{ article.description }}
            </p>

            {# Contenu #}
            <div style=\"line-height:1.8;font-size:.975rem;color:var(--text-dark);\">
                {{ article.contenu|nl2br }}
            </div>

            {# Auteur #}
            {% if article.auteur %}
            <div style=\"display:flex;align-items:center;gap:.75rem;
                        margin-top:2rem;padding-top:1.5rem;
                        border-top:2px solid var(--border-color);\">
                <div style=\"width:44px;height:44px;border-radius:50%;
                             background:var(--green-primary);
                             display:flex;align-items:center;justify-content:center;
                             color:white;font-weight:900;font-size:1.1rem;flex-shrink:0;\">
                    {{ article.auteur.prenom|slice(0,1)|upper }}
                </div>
                <div>
                    <div style=\"font-weight:700;font-size:.9rem;\">{{ article.auteur.fullName }}</div>
                    <div style=\"font-size:.8rem;color:var(--text-muted);\">Équipe CESIZen</div>
                </div>
            </div>
            {% endif %}

            {# Bouton favori #}
            {% if app.user %}
            <form method=\"post\"
                  action=\"{{ path('app_article_toggle_favorite', {slug: article.slug}) }}\"
                  style=\"margin-top:1.25rem;\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('favorite-' ~ article.id) }}\">
                <button type=\"submit\"
                        class=\"btn btn-outline\"
                        style=\"width:100%;\">
                    🤍 Ajouter aux favoris
                </button>
            </form>
            {% endif %}

        </div>
    </article>

    {# ── Articles liés ────────────────────────────────────── #}
    {% if relatedArticles|length > 0 %}
    <section style=\"margin-top:2.5rem;\">
        <h2 class=\"section-title\">📖 Articles similaires</h2>
        <div class=\"card-grid\">
            {% for related in relatedArticles %}
            <a href=\"{{ path('app_article_show', {slug: related.slug}) }}\" style=\"text-decoration:none;\">
                <div class=\"card\">
                    {% if related.imageUrl %}
                        <img src=\"{{ related.imageUrl }}\" alt=\"{{ related.titre }}\" class=\"card-img\">
                    {% else %}
                        <div class=\"card-img-placeholder\">📰</div>
                    {% endif %}
                    <div class=\"card-body\">
                        <div class=\"card-title\">{{ related.titre }}</div>
                        <div class=\"card-excerpt\">{{ related.description|slice(0,90) }}…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>🕐 {{ related.duree }} min</span>
                        <span style=\"color:var(--green-primary);font-weight:700;\">Lire →</span>
                    </div>
                </div>
            </a>
            {% endfor %}
        </div>
    </section>
    {% endif %}

    <div style=\"text-align:center;margin:2rem 0;\">
        <a href=\"{{ path('app_articles') }}\" class=\"btn btn-outline\">← Tous les articles</a>
    </div>

</div>
{% endblock %}
", "article/show.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\article\\show.html.twig");
    }
}
