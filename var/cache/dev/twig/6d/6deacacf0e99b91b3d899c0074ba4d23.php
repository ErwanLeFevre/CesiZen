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

/* bilan/index.html.twig */
class __TwigTemplate_45b65a114236d2a70cab246aa7781534 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/index.html.twig"));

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

        yield "Mon Bilan Stress – CESIZen";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<style>
.gauge-wrap  { position:relative; width:260px; height:145px; margin:0 auto 1rem; }
.gauge-svg   { width:100%; height:100%; }
.gauge-needle { transform-origin:130px 130px; transition:transform 1.4s cubic-bezier(.4,0,.2,1); }
.gauge-score-label {
    position:absolute; bottom:0; left:50%; transform:translateX(-50%);
    font-size:1.05rem; font-weight:900; color:var(--text-dark);
    background:white; padding:.15rem .75rem; border-radius:20px; box-shadow:var(--shadow-sm);
}
.bilan-hero {
    background:linear-gradient(160deg,var(--green-light) 0%,var(--yellow-light) 100%);
    border-radius:var(--radius-lg); padding:2rem 1.5rem;
    text-align:center; margin-bottom:1.5rem; box-shadow:var(--shadow-md);
}
.bilan-hero h1 { font-size:1.6rem; font-weight:900; color:var(--green-dark); margin-bottom:1.5rem; }
.stress-badge {
    display:inline-block; padding:.4rem 1.4rem; border-radius:20px;
    font-weight:900; font-size:1rem; color:white; margin-top:.75rem;
}
.advice-box {
    background:var(--green-mint); border-left:4px solid var(--green-primary);
    border-radius:var(--radius-md); padding:1.5rem; margin-bottom:1.5rem;
}
.advice-box h3 { color:var(--yellow-dark); font-size:1.05rem; font-weight:900; margin-bottom:.75rem; }
.advice-box p  { color:var(--text-dark); line-height:1.8; margin-bottom:.5rem; font-weight:500; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1.5rem; }
.detail-card {
    background:white; border-radius:var(--radius-md); padding:1.25rem;
    box-shadow:var(--shadow-sm); text-align:center;
}
.detail-card .num  { font-size:2rem; font-weight:900; }
.detail-card .lbl  { font-size:.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
.history-item {
    display:flex; align-items:center; justify-content:space-between;
    background:white; border-radius:var(--radius-sm); padding:.75rem 1rem;
    box-shadow:var(--shadow-sm); border-left:4px solid var(--green-primary);
    transition:transform var(--transition); text-decoration:none; color:inherit;
    margin-bottom:.5rem;
}
.history-item:hover { transform:translateX(4px); }
.no-bilan { text-align:center; padding:3rem 1.5rem; background:var(--green-mint); border-radius:var(--radius-lg); }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 50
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

        // line 51
        yield "<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    ";
        // line 53
        if (((isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 53, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 53, $this->source); })()), "scoreBilan", [], "any", false, false, false, 53))) {
            // line 54
            yield "    ";
            $context["score"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 54, $this->source); })()), "scoreBilan", [], "any", false, false, false, 54);
            // line 55
            yield "
    ";
            // line 57
            yield "    <div class=\"bilan-hero fade-in-up\">
        <h1>🧠 Mon Bilan Stress</h1>

        <div class=\"gauge-wrap\">
            <svg class=\"gauge-svg\" viewBox=\"0 0 260 140\" xmlns=\"http://www.w3.org/2000/svg\">
                <path d=\"M20,130 A110,110 0 0,1 240,130\" fill=\"none\" stroke=\"#e0e0e0\" stroke-width=\"28\"/>
                <path d=\"M20,130 A110,110 0 0,1 130,20\"  fill=\"none\" stroke=\"#4a9b52\" stroke-width=\"28\"/>
                <path d=\"M130,20 A110,110 0 0,1 208,60\"  fill=\"none\" stroke=\"#e8b800\" stroke-width=\"28\"/>
                <path d=\"M208,60 A110,110 0 0,1 240,130\" fill=\"none\" stroke=\"#e53935\" stroke-width=\"28\"/>
                <text x=\"32\"  y=\"116\" font-size=\"7.5\" font-weight=\"700\" fill=\"white\" transform=\"rotate(-60,32,116)\">PAS STRESSÉ</text>
                <text x=\"118\" y=\"26\"  font-size=\"7.5\" font-weight=\"700\" fill=\"#b8860b\">MOYEN</text>
                <text x=\"210\" y=\"72\"  font-size=\"7.5\" font-weight=\"700\" fill=\"white\" transform=\"rotate(45,210,72)\">STRESSÉ</text>
                <g class=\"gauge-needle\" id=\"gaugeNeedle\"
                   style=\"transform: rotate(";
            // line 70
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((((CoreExtension::getAttribute($this->env, $this->source, (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 70, $this->source); })()), "scoreCalcule", [], "any", false, false, false, 70) / 100) * 180) - 90), "html", null, true);
            yield "deg)\">
                    <line x1=\"130\" y1=\"130\" x2=\"130\" y2=\"42\" stroke=\"#1a3a1e\" stroke-width=\"3.5\" stroke-linecap=\"round\"/>
                    <circle cx=\"130\" cy=\"130\" r=\"7\" fill=\"#1a3a1e\"/>
                    <circle cx=\"130\" cy=\"130\" r=\"4\" fill=\"white\"/>
                </g>
            </svg>
            <div class=\"gauge-score-label\">Score : ";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 76, $this->source); })()), "scoreCalcule", [], "any", false, false, false, 76), "html", null, true);
            yield "</div>
        </div>

        <span class=\"stress-badge\" style=\"background:";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 79, $this->source); })()), "couleur", [], "any", false, false, false, 79), "html", null, true);
            yield ";\">
            ";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 80, $this->source); })()), "stresseLibelle", [], "any", false, false, false, 80), "html", null, true);
            yield "
        </span>
        <p style=\"font-size:.8rem;color:var(--text-muted);margin-top:.75rem;\">
            Bilan du ";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 83, $this->source); })()), "date", [], "any", false, false, false, 83), "d/m/Y"), "html", null, true);
            yield "
        </p>
    </div>

    ";
            // line 88
            yield "    <div class=\"detail-grid fade-in-up\">
        <div class=\"detail-card\">
            <div class=\"num\" style=\"color:#e53935;\">
                +";
            // line 91
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::reduce($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 91, $this->source); })()), "evenementsStressants", [], "any", false, false, false, 91), function ($__carry__, $__e__) use ($context, $macros) { $context["carry"] = $__carry__; $context["e"] = $__e__; return ((isset($context["carry"]) || array_key_exists("carry", $context) ? $context["carry"] : (function () { throw new RuntimeError('Variable "carry" does not exist.', 91, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, (isset($context["e"]) || array_key_exists("e", $context) ? $context["e"] : (function () { throw new RuntimeError('Variable "e" does not exist.', 91, $this->source); })()), "pointStresse", [], "any", false, false, false, 91)); }, 0), "html", null, true);
            yield "
            </div>
            <div class=\"lbl\">⚡ Points de stress</div>
            <div style=\"font-size:.75rem;color:var(--text-muted);margin-top:.25rem;\">
                ";
            // line 95
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 95, $this->source); })()), "evenementsStressants", [], "any", false, false, false, 95)), "html", null, true);
            yield " événement(s)
            </div>
        </div>
        <div class=\"detail-card\">
            <div class=\"num\" style=\"color:var(--green-primary);\">
                -";
            // line 100
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::reduce($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 100, $this->source); })()), "exercicesFaits", [], "any", false, false, false, 100), function ($__c__, $__e__) use ($context, $macros) { $context["c"] = $__c__; $context["e"] = $__e__; return ((isset($context["c"]) || array_key_exists("c", $context) ? $context["c"] : (function () { throw new RuntimeError('Variable "c" does not exist.', 100, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, (isset($context["e"]) || array_key_exists("e", $context) ? $context["e"] : (function () { throw new RuntimeError('Variable "e" does not exist.', 100, $this->source); })()), "pointReduction", [], "any", false, false, false, 100)); }, 0) + Twig\Extension\CoreExtension::reduce($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 100, $this->source); })()), "articlesLus", [], "any", false, false, false, 100), function ($__c__, $__a__) use ($context, $macros) { $context["c"] = $__c__; $context["a"] = $__a__; return ((isset($context["c"]) || array_key_exists("c", $context) ? $context["c"] : (function () { throw new RuntimeError('Variable "c" does not exist.', 100, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 100, $this->source); })()), "pointReduction", [], "any", false, false, false, 100)); }, 0)), "html", null, true);
            yield "
            </div>
            <div class=\"lbl\">💚 Points de réduction</div>
            <div style=\"font-size:.75rem;color:var(--text-muted);margin-top:.25rem;\">
                ";
            // line 104
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 104, $this->source); })()), "exercicesFaits", [], "any", false, false, false, 104)), "html", null, true);
            yield " exercice(s) · ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 104, $this->source); })()), "articlesLus", [], "any", false, false, false, 104)), "html", null, true);
            yield " article(s)
            </div>
        </div>
    </div>

    ";
            // line 110
            yield "    <div class=\"advice-box fade-in-up\">
        <h3>💡 Zone de Conseils :</h3>
        ";
            // line 112
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["score"]) || array_key_exists("score", $context) ? $context["score"] : (function () { throw new RuntimeError('Variable "score" does not exist.', 112, $this->source); })()), "commentaire", [], "any", false, false, false, 112), "
"));
            foreach ($context['_seq'] as $context["_key"] => $context["paragraph"]) {
                // line 113
                yield "            ";
                if ((($tmp = Twig\Extension\CoreExtension::trim($context["paragraph"])) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 114
                    yield "                <p>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::trim($context["paragraph"]), "html", null, true);
                    yield "</p>
            ";
                }
                // line 116
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['paragraph'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 117
            yield "    </div>

    ";
            // line 120
            yield "    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;\" class=\"fade-in-up\">
        <a href=\"";
            // line 121
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_questionnaire");
            yield "\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">
            🔄 Refaire le bilan
        </a>
        <a href=\"";
            // line 124
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_result", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["dernierBilan"]) || array_key_exists("dernierBilan", $context) ? $context["dernierBilan"] : (function () { throw new RuntimeError('Variable "dernierBilan" does not exist.', 124, $this->source); })()), "id", [], "any", false, false, false, 124)]), "html", null, true);
            yield "\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">
            📋 Voir le détail
        </a>
        <a href=\"";
            // line 127
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
            yield "\" class=\"btn btn-yellow\" style=\"flex:1;text-align:center;\">
            🧘 Exercices recommandés
        </a>
    </div>

    ";
        } else {
            // line 133
            yield "    ";
            // line 134
            yield "    <div class=\"no-bilan fade-in-up\">
        <div style=\"font-size:4rem;margin-bottom:1rem;\">📊</div>
        <h2 style=\"color:var(--green-dark);margin-bottom:.75rem;\">Faites votre premier bilan</h2>
        <p style=\"color:var(--text-muted);margin-bottom:1.5rem;\">
            Évaluez votre niveau de stress en répondant à quelques questions.<br>
            Vous recevrez des conseils personnalisés adaptés à votre situation.
        </p>
        <a href=\"";
            // line 141
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_questionnaire");
            yield "\" class=\"btn btn-primary btn-lg\">
            🚀 Commencer le questionnaire
        </a>
    </div>
    ";
        }
        // line 146
        yield "
    ";
        // line 148
        yield "    ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["historique"]) || array_key_exists("historique", $context) ? $context["historique"] : (function () { throw new RuntimeError('Variable "historique" does not exist.', 148, $this->source); })())) > 1)) {
            // line 149
            yield "    <section class=\"section\">
        <h2 class=\"section-title\">📈 Mon historique</h2>
        ";
            // line 151
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["historique"]) || array_key_exists("historique", $context) ? $context["historique"] : (function () { throw new RuntimeError('Variable "historique" does not exist.', 151, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["bilan"]) {
                // line 152
                yield "        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "scoreBilan", [], "any", false, false, false, 152)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 153
                    yield "        <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_result", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "id", [], "any", false, false, false, 153)]), "html", null, true);
                    yield "\" class=\"history-item\">
            <div>
                <div style=\"font-weight:700;font-size:.95rem;\">Bilan du ";
                    // line 155
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "date", [], "any", false, false, false, 155), "d/m/Y"), "html", null, true);
                    yield "</div>
                <div style=\"font-size:.8rem;color:var(--text-muted);\">
                    ";
                    // line 157
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "evenementsStressants", [], "any", false, false, false, 157)), "html", null, true);
                    yield " événement(s) ·
                    ";
                    // line 158
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "exercicesFaits", [], "any", false, false, false, 158)), "html", null, true);
                    yield " exercice(s) ·
                    ";
                    // line 159
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "articlesLus", [], "any", false, false, false, 159)), "html", null, true);
                    yield " article(s)
                </div>
            </div>
            <div style=\"display:flex;align-items:center;gap:.75rem;\">
                <span style=\"font-size:1.4rem;font-weight:900;color:";
                    // line 163
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "scoreBilan", [], "any", false, false, false, 163), "couleur", [], "any", false, false, false, 163), "html", null, true);
                    yield ";\">
                    ";
                    // line 164
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "scoreBilan", [], "any", false, false, false, 164), "scoreCalcule", [], "any", false, false, false, 164), "html", null, true);
                    yield "/100
                </span>
                <span style=\"background:";
                    // line 166
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "scoreBilan", [], "any", false, false, false, 166), "couleur", [], "any", false, false, false, 166), "html", null, true);
                    yield ";color:white;
                             font-size:.75rem;font-weight:700;padding:.2rem .75rem;border-radius:12px;\">
                    ";
                    // line 168
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["bilan"], "scoreBilan", [], "any", false, false, false, 168), "stresseLibelle", [], "any", false, false, false, 168), "html", null, true);
                    yield "
                </span>
            </div>
        </a>
        ";
                }
                // line 173
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['bilan'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 174
            yield "    </section>
    ";
        }
        // line 176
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
        return "bilan/index.html.twig";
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
        return array (  409 => 176,  405 => 174,  399 => 173,  391 => 168,  386 => 166,  381 => 164,  377 => 163,  370 => 159,  366 => 158,  362 => 157,  357 => 155,  351 => 153,  348 => 152,  344 => 151,  340 => 149,  337 => 148,  334 => 146,  326 => 141,  317 => 134,  315 => 133,  306 => 127,  300 => 124,  294 => 121,  291 => 120,  287 => 117,  281 => 116,  275 => 114,  272 => 113,  267 => 112,  263 => 110,  253 => 104,  246 => 100,  238 => 95,  231 => 91,  226 => 88,  219 => 83,  213 => 80,  209 => 79,  203 => 76,  194 => 70,  179 => 57,  176 => 55,  173 => 54,  171 => 53,  167 => 51,  154 => 50,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon Bilan Stress – CESIZen{% endblock %}

{% block stylesheets %}
<style>
.gauge-wrap  { position:relative; width:260px; height:145px; margin:0 auto 1rem; }
.gauge-svg   { width:100%; height:100%; }
.gauge-needle { transform-origin:130px 130px; transition:transform 1.4s cubic-bezier(.4,0,.2,1); }
.gauge-score-label {
    position:absolute; bottom:0; left:50%; transform:translateX(-50%);
    font-size:1.05rem; font-weight:900; color:var(--text-dark);
    background:white; padding:.15rem .75rem; border-radius:20px; box-shadow:var(--shadow-sm);
}
.bilan-hero {
    background:linear-gradient(160deg,var(--green-light) 0%,var(--yellow-light) 100%);
    border-radius:var(--radius-lg); padding:2rem 1.5rem;
    text-align:center; margin-bottom:1.5rem; box-shadow:var(--shadow-md);
}
.bilan-hero h1 { font-size:1.6rem; font-weight:900; color:var(--green-dark); margin-bottom:1.5rem; }
.stress-badge {
    display:inline-block; padding:.4rem 1.4rem; border-radius:20px;
    font-weight:900; font-size:1rem; color:white; margin-top:.75rem;
}
.advice-box {
    background:var(--green-mint); border-left:4px solid var(--green-primary);
    border-radius:var(--radius-md); padding:1.5rem; margin-bottom:1.5rem;
}
.advice-box h3 { color:var(--yellow-dark); font-size:1.05rem; font-weight:900; margin-bottom:.75rem; }
.advice-box p  { color:var(--text-dark); line-height:1.8; margin-bottom:.5rem; font-weight:500; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1.5rem; }
.detail-card {
    background:white; border-radius:var(--radius-md); padding:1.25rem;
    box-shadow:var(--shadow-sm); text-align:center;
}
.detail-card .num  { font-size:2rem; font-weight:900; }
.detail-card .lbl  { font-size:.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; }
.history-item {
    display:flex; align-items:center; justify-content:space-between;
    background:white; border-radius:var(--radius-sm); padding:.75rem 1rem;
    box-shadow:var(--shadow-sm); border-left:4px solid var(--green-primary);
    transition:transform var(--transition); text-decoration:none; color:inherit;
    margin-bottom:.5rem;
}
.history-item:hover { transform:translateX(4px); }
.no-bilan { text-align:center; padding:3rem 1.5rem; background:var(--green-mint); border-radius:var(--radius-lg); }
</style>
{% endblock %}

{% block body %}
<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    {% if dernierBilan and dernierBilan.scoreBilan %}
    {% set score = dernierBilan.scoreBilan %}

    {# ── Jauge principale ─────────────────────────────────── #}
    <div class=\"bilan-hero fade-in-up\">
        <h1>🧠 Mon Bilan Stress</h1>

        <div class=\"gauge-wrap\">
            <svg class=\"gauge-svg\" viewBox=\"0 0 260 140\" xmlns=\"http://www.w3.org/2000/svg\">
                <path d=\"M20,130 A110,110 0 0,1 240,130\" fill=\"none\" stroke=\"#e0e0e0\" stroke-width=\"28\"/>
                <path d=\"M20,130 A110,110 0 0,1 130,20\"  fill=\"none\" stroke=\"#4a9b52\" stroke-width=\"28\"/>
                <path d=\"M130,20 A110,110 0 0,1 208,60\"  fill=\"none\" stroke=\"#e8b800\" stroke-width=\"28\"/>
                <path d=\"M208,60 A110,110 0 0,1 240,130\" fill=\"none\" stroke=\"#e53935\" stroke-width=\"28\"/>
                <text x=\"32\"  y=\"116\" font-size=\"7.5\" font-weight=\"700\" fill=\"white\" transform=\"rotate(-60,32,116)\">PAS STRESSÉ</text>
                <text x=\"118\" y=\"26\"  font-size=\"7.5\" font-weight=\"700\" fill=\"#b8860b\">MOYEN</text>
                <text x=\"210\" y=\"72\"  font-size=\"7.5\" font-weight=\"700\" fill=\"white\" transform=\"rotate(45,210,72)\">STRESSÉ</text>
                <g class=\"gauge-needle\" id=\"gaugeNeedle\"
                   style=\"transform: rotate({{ ((score.scoreCalcule / 100) * 180) - 90 }}deg)\">
                    <line x1=\"130\" y1=\"130\" x2=\"130\" y2=\"42\" stroke=\"#1a3a1e\" stroke-width=\"3.5\" stroke-linecap=\"round\"/>
                    <circle cx=\"130\" cy=\"130\" r=\"7\" fill=\"#1a3a1e\"/>
                    <circle cx=\"130\" cy=\"130\" r=\"4\" fill=\"white\"/>
                </g>
            </svg>
            <div class=\"gauge-score-label\">Score : {{ score.scoreCalcule }}</div>
        </div>

        <span class=\"stress-badge\" style=\"background:{{ score.couleur }};\">
            {{ score.stresseLibelle }}
        </span>
        <p style=\"font-size:.8rem;color:var(--text-muted);margin-top:.75rem;\">
            Bilan du {{ dernierBilan.date|date('d/m/Y') }}
        </p>
    </div>

    {# ── Détails du calcul ────────────────────────────────── #}
    <div class=\"detail-grid fade-in-up\">
        <div class=\"detail-card\">
            <div class=\"num\" style=\"color:#e53935;\">
                +{{ dernierBilan.evenementsStressants|reduce((carry, e) => carry + e.pointStresse, 0) }}
            </div>
            <div class=\"lbl\">⚡ Points de stress</div>
            <div style=\"font-size:.75rem;color:var(--text-muted);margin-top:.25rem;\">
                {{ dernierBilan.evenementsStressants|length }} événement(s)
            </div>
        </div>
        <div class=\"detail-card\">
            <div class=\"num\" style=\"color:var(--green-primary);\">
                -{{ (dernierBilan.exercicesFaits|reduce((c,e)=>c+e.pointReduction,0) + dernierBilan.articlesLus|reduce((c,a)=>c+a.pointReduction,0)) }}
            </div>
            <div class=\"lbl\">💚 Points de réduction</div>
            <div style=\"font-size:.75rem;color:var(--text-muted);margin-top:.25rem;\">
                {{ dernierBilan.exercicesFaits|length }} exercice(s) · {{ dernierBilan.articlesLus|length }} article(s)
            </div>
        </div>
    </div>

    {# ── Conseils personnalisés ────────────────────────────── #}
    <div class=\"advice-box fade-in-up\">
        <h3>💡 Zone de Conseils :</h3>
        {% for paragraph in score.commentaire|split('\\n') %}
            {% if paragraph|trim %}
                <p>{{ paragraph|trim }}</p>
            {% endif %}
        {% endfor %}
    </div>

    {# ── Actions ──────────────────────────────────────────── #}
    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-bottom:2rem;\" class=\"fade-in-up\">
        <a href=\"{{ path('app_bilan_questionnaire') }}\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">
            🔄 Refaire le bilan
        </a>
        <a href=\"{{ path('app_bilan_result', {id: dernierBilan.id}) }}\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">
            📋 Voir le détail
        </a>
        <a href=\"{{ path('app_exercises') }}\" class=\"btn btn-yellow\" style=\"flex:1;text-align:center;\">
            🧘 Exercices recommandés
        </a>
    </div>

    {% else %}
    {# ── Pas encore de bilan ──────────────────────────────── #}
    <div class=\"no-bilan fade-in-up\">
        <div style=\"font-size:4rem;margin-bottom:1rem;\">📊</div>
        <h2 style=\"color:var(--green-dark);margin-bottom:.75rem;\">Faites votre premier bilan</h2>
        <p style=\"color:var(--text-muted);margin-bottom:1.5rem;\">
            Évaluez votre niveau de stress en répondant à quelques questions.<br>
            Vous recevrez des conseils personnalisés adaptés à votre situation.
        </p>
        <a href=\"{{ path('app_bilan_questionnaire') }}\" class=\"btn btn-primary btn-lg\">
            🚀 Commencer le questionnaire
        </a>
    </div>
    {% endif %}

    {# ── Historique ───────────────────────────────────────── #}
    {% if historique|length > 1 %}
    <section class=\"section\">
        <h2 class=\"section-title\">📈 Mon historique</h2>
        {% for bilan in historique %}
        {% if bilan.scoreBilan %}
        <a href=\"{{ path('app_bilan_result', {id: bilan.id}) }}\" class=\"history-item\">
            <div>
                <div style=\"font-weight:700;font-size:.95rem;\">Bilan du {{ bilan.date|date('d/m/Y') }}</div>
                <div style=\"font-size:.8rem;color:var(--text-muted);\">
                    {{ bilan.evenementsStressants|length }} événement(s) ·
                    {{ bilan.exercicesFaits|length }} exercice(s) ·
                    {{ bilan.articlesLus|length }} article(s)
                </div>
            </div>
            <div style=\"display:flex;align-items:center;gap:.75rem;\">
                <span style=\"font-size:1.4rem;font-weight:900;color:{{ bilan.scoreBilan.couleur }};\">
                    {{ bilan.scoreBilan.scoreCalcule }}/100
                </span>
                <span style=\"background:{{ bilan.scoreBilan.couleur }};color:white;
                             font-size:.75rem;font-weight:700;padding:.2rem .75rem;border-radius:12px;\">
                    {{ bilan.scoreBilan.stresseLibelle }}
                </span>
            </div>
        </a>
        {% endif %}
        {% endfor %}
    </section>
    {% endif %}

</div>
{% endblock %}
", "bilan/index.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\bilan\\index.html.twig");
    }
}
