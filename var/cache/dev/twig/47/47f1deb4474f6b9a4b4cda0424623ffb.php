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

/* bilan/result.html.twig */
class __TwigTemplate_ea058277350360bef42f34e77e19ff19 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/result.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/result.html.twig"));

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

        yield "Résultat Bilan – CESIZen";
        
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
        yield "<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    ";
        // line 8
        yield "    <div style=\"background:linear-gradient(160deg,var(--green-light),var(--yellow-light));
                border-radius:var(--radius-lg);padding:2rem 1.5rem;
                text-align:center;margin-bottom:1.5rem;box-shadow:var(--shadow-md);\"
         class=\"fade-in-up\">
        <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-bottom:1.25rem;\">
            🧠 Résultat de votre Bilan
        </h1>
        <div style=\"font-size:4.5rem;font-weight:900;color:";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 15, $this->source); })()), "scoreBilan", [], "any", false, false, false, 15), "couleur", [], "any", false, false, false, 15), "html", null, true);
        yield ";\">
            ";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 16, $this->source); })()), "scoreBilan", [], "any", false, false, false, 16), "scoreCalcule", [], "any", false, false, false, 16), "html", null, true);
        yield "
        </div>
        <div style=\"font-size:.9rem;color:var(--text-muted);margin-top:-.25rem;margin-bottom:.75rem;\">/100</div>
        <span style=\"display:inline-block;padding:.45rem 1.5rem;border-radius:20px;
                     background:";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 20, $this->source); })()), "scoreBilan", [], "any", false, false, false, 20), "couleur", [], "any", false, false, false, 20), "html", null, true);
        yield ";color:white;font-weight:900;\">
            ";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 21, $this->source); })()), "scoreBilan", [], "any", false, false, false, 21), "stresseLibelle", [], "any", false, false, false, 21), "html", null, true);
        yield "
        </span>
        <p style=\"font-size:.8rem;color:var(--text-muted);margin-top:.75rem;\">
            Bilan du ";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 24, $this->source); })()), "date", [], "any", false, false, false, 24), "d/m/Y"), "html", null, true);
        yield "
        </p>
    </div>

    ";
        // line 29
        yield "    <div style=\"display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid #e53935;\">
            <div style=\"font-size:1.8rem;font-weight:900;color:#e53935;\">
                ";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 32, $this->source); })()), "points_stress", [], "any", false, false, false, 32), "html", null, true);
        yield "
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Points stress
            </div>
        </div>
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid var(--green-primary);\">
            <div style=\"font-size:1.8rem;font-weight:900;color:var(--green-primary);\">
                -";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 40, $this->source); })()), "points_reduction", [], "any", false, false, false, 40), "html", null, true);
        yield "
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Points réduits
            </div>
        </div>
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 46, $this->source); })()), "scoreBilan", [], "any", false, false, false, 46), "couleur", [], "any", false, false, false, 46), "html", null, true);
        yield ";\">
            <div style=\"font-size:1.8rem;font-weight:900;color:";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 47, $this->source); })()), "scoreBilan", [], "any", false, false, false, 47), "couleur", [], "any", false, false, false, 47), "html", null, true);
        yield ";\">
                ";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["details"]) || array_key_exists("details", $context) ? $context["details"] : (function () { throw new RuntimeError('Variable "details" does not exist.', 48, $this->source); })()), "score_final", [], "any", false, false, false, 48), "html", null, true);
        yield "
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Score final
            </div>
        </div>
    </div>

    ";
        // line 57
        yield "    <div style=\"background:var(--green-mint);border-left:4px solid var(--green-primary);
                border-radius:var(--radius-md);padding:1.5rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"color:var(--yellow-dark);font-size:1.05rem;font-weight:900;margin-bottom:.75rem;\">💡 Conseils personnalisés</h3>
        ";
        // line 60
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 60, $this->source); })()), "scoreBilan", [], "any", false, false, false, 60), "commentaire", [], "any", false, false, false, 60), "
"));
        foreach ($context['_seq'] as $context["_key"] => $context["paragraph"]) {
            // line 61
            yield "            ";
            if ((($tmp = Twig\Extension\CoreExtension::trim($context["paragraph"])) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 62
                yield "                <p style=\"font-weight:600;line-height:1.7;margin-bottom:.5rem;\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::trim($context["paragraph"]), "html", null, true);
                yield "</p>
            ";
            }
            // line 64
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['paragraph'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 65
        yield "    </div>

    ";
        // line 68
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 68, $this->source); })()), "evenementsStressants", [], "any", false, false, false, 68)) > 0)) {
            // line 69
            yield "    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">⚡ Événements stressants déclarés</h3>
        ";
            // line 71
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 71, $this->source); })()), "evenementsStressants", [], "any", false, false, false, 71));
            foreach ($context['_seq'] as $context["_key"] => $context["e"]) {
                // line 72
                yield "        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">";
                // line 73
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "libelle", [], "any", false, false, false, 73), "html", null, true);
                yield "</span>
            <span style=\"font-weight:700;font-size:.875rem;color:#e53935;white-space:nowrap;\">+";
                // line 74
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["e"], "pointStresse", [], "any", false, false, false, 74), "html", null, true);
                yield " pts</span>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['e'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 77
            yield "    </div>
    ";
        }
        // line 79
        yield "
    ";
        // line 81
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 81, $this->source); })()), "exercicesFaits", [], "any", false, false, false, 81)) > 0)) {
            // line 82
            yield "    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">🧘 Exercices pratiqués</h3>
        ";
            // line 84
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 84, $this->source); })()), "exercicesFaits", [], "any", false, false, false, 84));
            foreach ($context['_seq'] as $context["_key"] => $context["ef"]) {
                // line 85
                yield "        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">";
                // line 86
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["ef"], "exercice", [], "any", false, false, false, 86), "titre", [], "any", false, false, false, 86), "html", null, true);
                yield "</span>
            <span style=\"font-weight:700;font-size:.875rem;color:var(--green-primary);white-space:nowrap;\">-";
                // line 87
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ef"], "pointReduction", [], "any", false, false, false, 87), "html", null, true);
                yield " pts</span>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ef'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 90
            yield "    </div>
    ";
        }
        // line 92
        yield "
    ";
        // line 94
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 94, $this->source); })()), "articlesLus", [], "any", false, false, false, 94)) > 0)) {
            // line 95
            yield "    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">📰 Articles lus</h3>
        ";
            // line 97
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 97, $this->source); })()), "articlesLus", [], "any", false, false, false, 97));
            foreach ($context['_seq'] as $context["_key"] => $context["al"]) {
                // line 98
                yield "        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["al"], "article", [], "any", false, false, false, 99), "titre", [], "any", false, false, false, 99), "html", null, true);
                yield "</span>
            <span style=\"font-weight:700;font-size:.875rem;color:var(--green-primary);white-space:nowrap;\">-";
                // line 100
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["al"], "pointReduction", [], "any", false, false, false, 100), "html", null, true);
                yield " pts</span>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['al'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 103
            yield "    </div>
    ";
        }
        // line 105
        yield "
    ";
        // line 107
        yield "    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 107, $this->source); })()), "notes", [], "any", false, false, false, 107)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 108
            yield "    <div style=\"background:var(--yellow-light);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--yellow-dark);margin-bottom:.5rem;\">📝 Vos notes</h3>
        <p style=\"color:var(--text-dark);\">";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bilan"]) || array_key_exists("bilan", $context) ? $context["bilan"] : (function () { throw new RuntimeError('Variable "bilan" does not exist.', 110, $this->source); })()), "notes", [], "any", false, false, false, 110), "html", null, true);
            yield "</p>
    </div>
    ";
        }
        // line 113
        yield "
    ";
        // line 115
        yield "    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;\" class=\"fade-in-up\">
        <a href=\"";
        // line 116
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan");
        yield "\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">← Retour au bilan</a>
        <a href=\"";
        // line 117
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_questionnaire");
        yield "\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">🔄 Nouveau bilan</a>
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
        return "bilan/result.html.twig";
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
        return array (  339 => 117,  335 => 116,  332 => 115,  329 => 113,  323 => 110,  319 => 108,  316 => 107,  313 => 105,  309 => 103,  300 => 100,  296 => 99,  293 => 98,  289 => 97,  285 => 95,  282 => 94,  279 => 92,  275 => 90,  266 => 87,  262 => 86,  259 => 85,  255 => 84,  251 => 82,  248 => 81,  245 => 79,  241 => 77,  232 => 74,  228 => 73,  225 => 72,  221 => 71,  217 => 69,  214 => 68,  210 => 65,  204 => 64,  198 => 62,  195 => 61,  190 => 60,  185 => 57,  174 => 48,  170 => 47,  166 => 46,  157 => 40,  146 => 32,  141 => 29,  134 => 24,  128 => 21,  124 => 20,  117 => 16,  113 => 15,  104 => 8,  100 => 5,  87 => 4,  64 => 2,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}Résultat Bilan – CESIZen{% endblock %}

{% block body %}
<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    {# ── Header résultat ──────────────────────────────────── #}
    <div style=\"background:linear-gradient(160deg,var(--green-light),var(--yellow-light));
                border-radius:var(--radius-lg);padding:2rem 1.5rem;
                text-align:center;margin-bottom:1.5rem;box-shadow:var(--shadow-md);\"
         class=\"fade-in-up\">
        <h1 style=\"font-size:1.4rem;font-weight:900;color:var(--green-dark);margin-bottom:1.25rem;\">
            🧠 Résultat de votre Bilan
        </h1>
        <div style=\"font-size:4.5rem;font-weight:900;color:{{ bilan.scoreBilan.couleur }};\">
            {{ bilan.scoreBilan.scoreCalcule }}
        </div>
        <div style=\"font-size:.9rem;color:var(--text-muted);margin-top:-.25rem;margin-bottom:.75rem;\">/100</div>
        <span style=\"display:inline-block;padding:.45rem 1.5rem;border-radius:20px;
                     background:{{ bilan.scoreBilan.couleur }};color:white;font-weight:900;\">
            {{ bilan.scoreBilan.stresseLibelle }}
        </span>
        <p style=\"font-size:.8rem;color:var(--text-muted);margin-top:.75rem;\">
            Bilan du {{ bilan.date|date('d/m/Y') }}
        </p>
    </div>

    {# ── Décomposition du score ────────────────────────────── #}
    <div style=\"display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid #e53935;\">
            <div style=\"font-size:1.8rem;font-weight:900;color:#e53935;\">
                {{ details.points_stress }}
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Points stress
            </div>
        </div>
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid var(--green-primary);\">
            <div style=\"font-size:1.8rem;font-weight:900;color:var(--green-primary);\">
                -{{ details.points_reduction }}
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Points réduits
            </div>
        </div>
        <div style=\"background:white;border-radius:var(--radius-md);padding:1rem;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid {{ bilan.scoreBilan.couleur }};\">
            <div style=\"font-size:1.8rem;font-weight:900;color:{{ bilan.scoreBilan.couleur }};\">
                {{ details.score_final }}
            </div>
            <div style=\"font-size:.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;\">
                Score final
            </div>
        </div>
    </div>

    {# ── Conseils ─────────────────────────────────────────── #}
    <div style=\"background:var(--green-mint);border-left:4px solid var(--green-primary);
                border-radius:var(--radius-md);padding:1.5rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"color:var(--yellow-dark);font-size:1.05rem;font-weight:900;margin-bottom:.75rem;\">💡 Conseils personnalisés</h3>
        {% for paragraph in bilan.scoreBilan.commentaire|split('\\n') %}
            {% if paragraph|trim %}
                <p style=\"font-weight:600;line-height:1.7;margin-bottom:.5rem;\">{{ paragraph|trim }}</p>
            {% endif %}
        {% endfor %}
    </div>

    {# ── Événements stressants ────────────────────────────── #}
    {% if bilan.evenementsStressants|length > 0 %}
    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">⚡ Événements stressants déclarés</h3>
        {% for e in bilan.evenementsStressants %}
        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">{{ e.libelle }}</span>
            <span style=\"font-weight:700;font-size:.875rem;color:#e53935;white-space:nowrap;\">+{{ e.pointStresse }} pts</span>
        </div>
        {% endfor %}
    </div>
    {% endif %}

    {# ── Exercices faits ──────────────────────────────────── #}
    {% if bilan.exercicesFaits|length > 0 %}
    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">🧘 Exercices pratiqués</h3>
        {% for ef in bilan.exercicesFaits %}
        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">{{ ef.exercice.titre }}</span>
            <span style=\"font-weight:700;font-size:.875rem;color:var(--green-primary);white-space:nowrap;\">-{{ ef.pointReduction }} pts</span>
        </div>
        {% endfor %}
    </div>
    {% endif %}

    {# ── Articles lus ─────────────────────────────────────── #}
    {% if bilan.articlesLus|length > 0 %}
    <div style=\"background:white;border-radius:var(--radius-md);padding:1.5rem;box-shadow:var(--shadow-sm);margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--green-dark);margin-bottom:1rem;\">📰 Articles lus</h3>
        {% for al in bilan.articlesLus %}
        <div style=\"display:flex;justify-content:space-between;align-items:center;padding:.5rem 0;border-bottom:1px solid var(--border-color);\">
            <span style=\"font-size:.875rem;flex:1;\">{{ al.article.titre }}</span>
            <span style=\"font-weight:700;font-size:.875rem;color:var(--green-primary);white-space:nowrap;\">-{{ al.pointReduction }} pts</span>
        </div>
        {% endfor %}
    </div>
    {% endif %}

    {# ── Notes ────────────────────────────────────────────── #}
    {% if bilan.notes %}
    <div style=\"background:var(--yellow-light);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1.5rem;\" class=\"fade-in-up\">
        <h3 style=\"font-weight:900;color:var(--yellow-dark);margin-bottom:.5rem;\">📝 Vos notes</h3>
        <p style=\"color:var(--text-dark);\">{{ bilan.notes }}</p>
    </div>
    {% endif %}

    {# ── Actions ──────────────────────────────────────────── #}
    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;\" class=\"fade-in-up\">
        <a href=\"{{ path('app_bilan') }}\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">← Retour au bilan</a>
        <a href=\"{{ path('app_bilan_questionnaire') }}\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">🔄 Nouveau bilan</a>
    </div>

</div>
{% endblock %}
", "bilan/result.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\bilan\\result.html.twig");
    }
}
