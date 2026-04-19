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

/* home/index.html.twig */
class __TwigTemplate_49f7a94911eacc15f858d7eefebd4c5e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "home/index.html.twig"));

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

        yield "CESIZen – Accueil";
        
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
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "user", [], "any", false, false, false, 8)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "<section class=\"hero\">
    <div class=\"container\">
        <h1>🧘 Bienvenue sur CESIZen</h1>
        <p>L'application qui vous accompagne pour une meilleure santé mentale, au quotidien.</p>
        <div style=\"display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;\">
            <a href=\"";
            // line 14
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\" class=\"btn btn-yellow btn-lg\">Créer un compte gratuit</a>
            <a href=\"";
            // line 15
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\" class=\"btn btn-outline btn-lg\" style=\"border-color:white;color:white;\">Se connecter</a>
        </div>
    </div>
</section>
";
        }
        // line 20
        yield "
<div class=\"container\">

    ";
        // line 24
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["featuredArticles"]) || array_key_exists("featuredArticles", $context) ? $context["featuredArticles"] : (function () { throw new RuntimeError('Variable "featuredArticles" does not exist.', 24, $this->source); })())) > 0)) {
            // line 25
            yield "    <section class=\"section\">
        <div class=\"featured-section fade-in-up\">
            <h2 class=\"featured-title\">✨ À la une :</h2>
            <div class=\"featured-list\">
                ";
            // line 29
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["featuredArticles"]) || array_key_exists("featuredArticles", $context) ? $context["featuredArticles"] : (function () { throw new RuntimeError('Variable "featuredArticles" does not exist.', 29, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 30
                yield "                <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_article_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 30)]), "html", null, true);
                yield "\" class=\"featured-item\">
                    ";
                // line 31
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 32
                    yield "                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 32), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 32), "html", null, true);
                    yield "\" class=\"featured-item-img\">
                    ";
                } else {
                    // line 34
                    yield "                        <div class=\"featured-item-img-placeholder\">📰</div>
                    ";
                }
                // line 36
                yield "                    <div class=\"featured-item-content\">
                        ";
                // line 37
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 38
                    yield "                            <div class=\"featured-item-cat\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 38), "name", [], "any", false, false, false, 38), "html", null, true);
                    yield "</div>
                        ";
                }
                // line 40
                yield "                        <div class=\"featured-item-title\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 40), "html", null, true);
                yield "</div>
                        <div class=\"featured-item-excerpt\">";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 41), 0, 120), "html", null, true);
                yield "…</div>
                    </div>
                </a>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['article'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 45
            yield "            </div>
        </div>
    </section>
    ";
        }
        // line 49
        yield "
    ";
        // line 51
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["latestArticles"]) || array_key_exists("latestArticles", $context) ? $context["latestArticles"] : (function () { throw new RuntimeError('Variable "latestArticles" does not exist.', 51, $this->source); })())) > 0)) {
            // line 52
            yield "    <section class=\"section\">
        <h2 class=\"section-title\">📚 Derniers articles</h2>
        <div class=\"card-grid\">
            ";
            // line 55
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["latestArticles"]) || array_key_exists("latestArticles", $context) ? $context["latestArticles"] : (function () { throw new RuntimeError('Variable "latestArticles" does not exist.', 55, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 56
                yield "            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_article_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "slug", [], "any", false, false, false, 56)]), "html", null, true);
                yield "\" style=\"text-decoration:none;\">
                <div class=\"card\">
                    ";
                // line 58
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 59
                    yield "                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "imageUrl", [], "any", false, false, false, 59), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 59), "html", null, true);
                    yield "\" class=\"card-img\">
                    ";
                } else {
                    // line 61
                    yield "                        <div class=\"card-img-placeholder\">📖</div>
                    ";
                }
                // line 63
                yield "                    <div class=\"card-body\">
                        ";
                // line 64
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 64)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 65
                    yield "                            <div class=\"card-category\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "category", [], "any", false, false, false, 65), "name", [], "any", false, false, false, 65), "html", null, true);
                    yield "</div>
                        ";
                }
                // line 67
                yield "                        <div class=\"card-title\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, false, 67), "html", null, true);
                yield "</div>
                        <div class=\"card-excerpt\">";
                // line 68
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["article"], "excerpt", [], "any", false, false, false, 68), 0, 100), "html", null, true);
                yield "…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>🕐 ";
                // line 71
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "readingTimeMinutes", [], "any", false, false, false, 71), "html", null, true);
                yield " min de lecture</span>
                        ";
                // line 72
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 73
                    yield "                            <span>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "publishedAt", [], "any", false, false, false, 73), "d/m/Y"), "html", null, true);
                    yield "</span>
                        ";
                }
                // line 75
                yield "                    </div>
                </div>
            </a>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['article'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 79
            yield "        </div>
        <div style=\"text-align:center;margin-top:2rem;\">
            <a href=\"";
            // line 81
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_articles");
            yield "\" class=\"btn btn-outline\">Voir tous les articles →</a>
        </div>
    </section>
    ";
        }
        // line 85
        yield "
    ";
        // line 87
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["exercises"]) || array_key_exists("exercises", $context) ? $context["exercises"] : (function () { throw new RuntimeError('Variable "exercises" does not exist.', 87, $this->source); })())) > 0)) {
            // line 88
            yield "    <section class=\"section\">
        <h2 class=\"section-title\">🧘 Exercices du moment</h2>
        <div class=\"card-grid\">
            ";
            // line 91
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["exercises"]) || array_key_exists("exercises", $context) ? $context["exercises"] : (function () { throw new RuntimeError('Variable "exercises" does not exist.', 91, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["exercise"]) {
                // line 92
                yield "            <a href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercise_show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "slug", [], "any", false, false, false, 92)]), "html", null, true);
                yield "\" style=\"text-decoration:none;\">
                <div class=\"card\">
                    ";
                // line 94
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "imageUrl", [], "any", false, false, false, 94)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 95
                    yield "                        <img src=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "imageUrl", [], "any", false, false, false, 95), "html", null, true);
                    yield "\" alt=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "title", [], "any", false, false, false, 95), "html", null, true);
                    yield "\" class=\"card-img\">
                    ";
                } else {
                    // line 97
                    yield "                        <div class=\"card-img-placeholder\">
                            ";
                    // line 98
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "type", [], "any", false, false, false, 98) == "breathing")) {
                        yield "🫁
                            ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 99
$context["exercise"], "type", [], "any", false, false, false, 99) == "meditation")) {
                        yield "🧘
                            ";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 100
$context["exercise"], "type", [], "any", false, false, false, 100) == "yoga")) {
                        yield "🌿
                            ";
                    } else {
                        // line 101
                        yield "❤️";
                    }
                    // line 102
                    yield "                        </div>
                    ";
                }
                // line 104
                yield "                    <div class=\"card-body\">
                        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.5rem;\">
                            <span class=\"exercise-type-badge\">";
                // line 106
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "typeLabel", [], "any", false, false, false, 106), "html", null, true);
                yield "</span>
                            <span class=\"difficulty-badge ";
                // line 107
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "difficulty", [], "any", false, false, false, 107), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "difficulty", [], "any", false, false, false, 107)), "html", null, true);
                yield "</span>
                        </div>
                        <div class=\"card-title\">";
                // line 109
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "title", [], "any", false, false, false, 109), "html", null, true);
                yield "</div>
                        <div class=\"card-excerpt\">";
                // line 110
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "description", [], "any", false, false, false, 110), 0, 90), "html", null, true);
                yield "…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>⏱ ";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["exercise"], "durationMinutes", [], "any", false, false, false, 113), "html", null, true);
                yield " minutes</span>
                        <span style=\"color:var(--green-primary);font-weight:700;\">Commencer →</span>
                    </div>
                </div>
            </a>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['exercise'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 119
            yield "        </div>
        <div style=\"text-align:center;margin-top:2rem;\">
            <a href=\"";
            // line 121
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
            yield "\" class=\"btn btn-outline\">Voir tous les exercices →</a>
        </div>
    </section>
    ";
        }
        // line 125
        yield "
    ";
        // line 127
        yield "    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 127, $this->source); })()), "user", [], "any", false, false, false, 127)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 128
            yield "    <section class=\"section\">
        <div style=\"background:linear-gradient(135deg,var(--green-primary),var(--green-dark));border-radius:var(--radius-lg);padding:2.5rem;text-align:center;color:white;\">
            <h2 style=\"font-size:1.6rem;font-weight:900;margin-bottom:.75rem;\">📊 Comment vous sentez-vous aujourd'hui ?</h2>
            <p style=\"opacity:.9;margin-bottom:1.5rem;\">Faites votre bilan de stress en 2 minutes et obtenez des conseils personnalisés.</p>
            <a href=\"";
            // line 132
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_questionnaire");
            yield "\" class=\"btn btn-yellow btn-lg\">Faire mon bilan stress</a>
        </div>
    </section>
    ";
        }
        // line 136
        yield "
    ";
        // line 138
        yield "    ";
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 138, $this->source); })()), "user", [], "any", false, false, false, 138)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 139
            yield "    <section class=\"section\">
        <div style=\"display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-bottom:2rem;\">
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">📰</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Articles & Conseils</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Des articles rédigés par des experts en santé mentale pour vous accompagner.</p>
            </div>
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">🧘</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Exercices guidés</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Méditation, respiration, yoga… des exercices pratiques à faire chez vous.</p>
            </div>
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">📊</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Bilan personnalisé</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Évaluez votre niveau de stress et suivez votre évolution dans le temps.</p>
            </div>
        </div>
    </section>
    ";
        }
        // line 159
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
        return "home/index.html.twig";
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
        return array (  431 => 159,  409 => 139,  406 => 138,  403 => 136,  396 => 132,  390 => 128,  387 => 127,  384 => 125,  377 => 121,  373 => 119,  361 => 113,  355 => 110,  351 => 109,  344 => 107,  340 => 106,  336 => 104,  332 => 102,  329 => 101,  324 => 100,  320 => 99,  316 => 98,  313 => 97,  305 => 95,  303 => 94,  297 => 92,  293 => 91,  288 => 88,  285 => 87,  282 => 85,  275 => 81,  271 => 79,  262 => 75,  256 => 73,  254 => 72,  250 => 71,  244 => 68,  239 => 67,  233 => 65,  231 => 64,  228 => 63,  224 => 61,  216 => 59,  214 => 58,  208 => 56,  204 => 55,  199 => 52,  196 => 51,  193 => 49,  187 => 45,  177 => 41,  172 => 40,  166 => 38,  164 => 37,  161 => 36,  157 => 34,  149 => 32,  147 => 31,  142 => 30,  138 => 29,  132 => 25,  129 => 24,  124 => 20,  116 => 15,  112 => 14,  105 => 9,  103 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}CESIZen – Accueil{% endblock %}

{% block body %}

{# ── HERO (visiteurs non connectés uniquement) ─────────────── #}
{% if not app.user %}
<section class=\"hero\">
    <div class=\"container\">
        <h1>🧘 Bienvenue sur CESIZen</h1>
        <p>L'application qui vous accompagne pour une meilleure santé mentale, au quotidien.</p>
        <div style=\"display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;\">
            <a href=\"{{ path('app_register') }}\" class=\"btn btn-yellow btn-lg\">Créer un compte gratuit</a>
            <a href=\"{{ path('app_login') }}\" class=\"btn btn-outline btn-lg\" style=\"border-color:white;color:white;\">Se connecter</a>
        </div>
    </div>
</section>
{% endif %}

<div class=\"container\">

    {# ── À LA UNE ─────────────────────────────────────────────── #}
    {% if featuredArticles|length > 0 %}
    <section class=\"section\">
        <div class=\"featured-section fade-in-up\">
            <h2 class=\"featured-title\">✨ À la une :</h2>
            <div class=\"featured-list\">
                {% for article in featuredArticles %}
                <a href=\"{{ path('app_article_show', {slug: article.slug}) }}\" class=\"featured-item\">
                    {% if article.imageUrl %}
                        <img src=\"{{ article.imageUrl }}\" alt=\"{{ article.title }}\" class=\"featured-item-img\">
                    {% else %}
                        <div class=\"featured-item-img-placeholder\">📰</div>
                    {% endif %}
                    <div class=\"featured-item-content\">
                        {% if article.category %}
                            <div class=\"featured-item-cat\">{{ article.category.name }}</div>
                        {% endif %}
                        <div class=\"featured-item-title\">{{ article.title }}</div>
                        <div class=\"featured-item-excerpt\">{{ article.excerpt|slice(0, 120) }}…</div>
                    </div>
                </a>
                {% endfor %}
            </div>
        </div>
    </section>
    {% endif %}

    {# ── DERNIERS ARTICLES ────────────────────────────────────── #}
    {% if latestArticles|length > 0 %}
    <section class=\"section\">
        <h2 class=\"section-title\">📚 Derniers articles</h2>
        <div class=\"card-grid\">
            {% for article in latestArticles %}
            <a href=\"{{ path('app_article_show', {slug: article.slug}) }}\" style=\"text-decoration:none;\">
                <div class=\"card\">
                    {% if article.imageUrl %}
                        <img src=\"{{ article.imageUrl }}\" alt=\"{{ article.title }}\" class=\"card-img\">
                    {% else %}
                        <div class=\"card-img-placeholder\">📖</div>
                    {% endif %}
                    <div class=\"card-body\">
                        {% if article.category %}
                            <div class=\"card-category\">{{ article.category.name }}</div>
                        {% endif %}
                        <div class=\"card-title\">{{ article.title }}</div>
                        <div class=\"card-excerpt\">{{ article.excerpt|slice(0, 100) }}…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>🕐 {{ article.readingTimeMinutes }} min de lecture</span>
                        {% if article.publishedAt %}
                            <span>{{ article.publishedAt|date('d/m/Y') }}</span>
                        {% endif %}
                    </div>
                </div>
            </a>
            {% endfor %}
        </div>
        <div style=\"text-align:center;margin-top:2rem;\">
            <a href=\"{{ path('app_articles') }}\" class=\"btn btn-outline\">Voir tous les articles →</a>
        </div>
    </section>
    {% endif %}

    {# ── EXERCICES ────────────────────────────────────────────── #}
    {% if exercises|length > 0 %}
    <section class=\"section\">
        <h2 class=\"section-title\">🧘 Exercices du moment</h2>
        <div class=\"card-grid\">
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
                            {% else %}❤️{% endif %}
                        </div>
                    {% endif %}
                    <div class=\"card-body\">
                        <div style=\"display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.5rem;\">
                            <span class=\"exercise-type-badge\">{{ exercise.typeLabel }}</span>
                            <span class=\"difficulty-badge {{ exercise.difficulty }}\">{{ exercise.difficulty|capitalize }}</span>
                        </div>
                        <div class=\"card-title\">{{ exercise.title }}</div>
                        <div class=\"card-excerpt\">{{ exercise.description|slice(0, 90) }}…</div>
                    </div>
                    <div class=\"card-footer\">
                        <span>⏱ {{ exercise.durationMinutes }} minutes</span>
                        <span style=\"color:var(--green-primary);font-weight:700;\">Commencer →</span>
                    </div>
                </div>
            </a>
            {% endfor %}
        </div>
        <div style=\"text-align:center;margin-top:2rem;\">
            <a href=\"{{ path('app_exercises') }}\" class=\"btn btn-outline\">Voir tous les exercices →</a>
        </div>
    </section>
    {% endif %}

    {# ── CTA bilan (utilisateurs connectés) ──────────────────── #}
    {% if app.user %}
    <section class=\"section\">
        <div style=\"background:linear-gradient(135deg,var(--green-primary),var(--green-dark));border-radius:var(--radius-lg);padding:2.5rem;text-align:center;color:white;\">
            <h2 style=\"font-size:1.6rem;font-weight:900;margin-bottom:.75rem;\">📊 Comment vous sentez-vous aujourd'hui ?</h2>
            <p style=\"opacity:.9;margin-bottom:1.5rem;\">Faites votre bilan de stress en 2 minutes et obtenez des conseils personnalisés.</p>
            <a href=\"{{ path('app_bilan_questionnaire') }}\" class=\"btn btn-yellow btn-lg\">Faire mon bilan stress</a>
        </div>
    </section>
    {% endif %}

    {# ── CTA non connectés ────────────────────────────────────── #}
    {% if not app.user %}
    <section class=\"section\">
        <div style=\"display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-bottom:2rem;\">
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">📰</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Articles & Conseils</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Des articles rédigés par des experts en santé mentale pour vous accompagner.</p>
            </div>
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">🧘</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Exercices guidés</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Méditation, respiration, yoga… des exercices pratiques à faire chez vous.</p>
            </div>
            <div class=\"card\" style=\"text-align:center;padding:1.5rem;\">
                <div style=\"font-size:3rem;margin-bottom:.75rem;\">📊</div>
                <h3 style=\"color:var(--green-primary);margin-bottom:.5rem;\">Bilan personnalisé</h3>
                <p style=\"font-size:.875rem;color:var(--text-muted);\">Évaluez votre niveau de stress et suivez votre évolution dans le temps.</p>
            </div>
        </div>
    </section>
    {% endif %}

</div>
{% endblock %}
", "home/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\home\\index.html.twig");
    }
}
