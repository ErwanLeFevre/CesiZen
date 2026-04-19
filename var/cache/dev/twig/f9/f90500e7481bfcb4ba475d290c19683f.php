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

/* exercise/show.html.twig */
class __TwigTemplate_172b9fc298397054366601d5f2337ce8 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "exercise/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "exercise/show.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 3, $this->source); })()), "title", [], "any", false, false, false, 3), "html", null, true);
        yield " – CESIZen";
        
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
.exercise-timer {
    background:linear-gradient(135deg,var(--green-primary),var(--green-dark));
    color:white; border-radius:var(--radius-lg); padding:1.5rem;
    text-align:center; margin-bottom:1.5rem;
}
.timer-display { font-size:3.5rem; font-weight:900; font-variant-numeric:tabular-nums; letter-spacing:2px; }
.timer-label   { font-size:.9rem; opacity:.8; margin-top:.25rem; }
.timer-btns    { display:flex; gap:.75rem; justify-content:center; margin-top:1.25rem; }
.timer-btn {
    padding:.6rem 1.4rem; border-radius:var(--radius-sm); border:2px solid white;
    background:transparent; color:white; font-weight:700; cursor:pointer;
    transition:all .2s;
}
.timer-btn:hover, .timer-btn.active { background:white; color:var(--green-dark); }

.step-list { display:flex; flex-direction:column; gap:.75rem; }
.step-item {
    display:flex; gap:1rem; align-items:flex-start;
    background:white; border-radius:var(--radius-md);
    padding:1rem; box-shadow:var(--shadow-sm);
    border-left:4px solid var(--green-light);
    transition:border-color .3s;
}
.step-item.current { border-left-color:var(--green-primary); background:var(--green-mint); }
.step-number {
    min-width:32px; height:32px; border-radius:50%;
    background:var(--green-light); color:var(--green-dark);
    display:flex; align-items:center; justify-content:center;
    font-weight:900; font-size:.85rem;
}
.step-item.current .step-number { background:var(--green-primary); color:white; }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 41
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

        // line 42
        yield "<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    ";
        // line 45
        yield "    <div style=\"margin-bottom:1.25rem;\" class=\"fade-in-up\">
        <nav style=\"font-size:.8rem;color:var(--text-muted);margin-bottom:.75rem;\">
            <a href=\"";
        // line 47
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
        yield "\">Exercices</a> › ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 47, $this->source); })()), "title", [], "any", false, false, false, 47), "html", null, true);
        yield "
        </nav>
        <h1 style=\"font-size:1.5rem;font-weight:900;color:var(--green-dark);\">";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 49, $this->source); })()), "title", [], "any", false, false, false, 49), "html", null, true);
        yield "</h1>
        <div style=\"display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.5rem;\">
            <span class=\"exercise-type-badge\">";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 51, $this->source); })()), "typeLabel", [], "any", false, false, false, 51), "html", null, true);
        yield "</span>
            <span class=\"difficulty-badge ";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 52, $this->source); })()), "difficulty", [], "any", false, false, false, 52), "html", null, true);
        yield "\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 52, $this->source); })()), "difficulty", [], "any", false, false, false, 52)), "html", null, true);
        yield "</span>
            <span style=\"font-size:.8rem;color:var(--text-muted);padding:.2rem .5rem;\">⏱ ";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 53, $this->source); })()), "durationMinutes", [], "any", false, false, false, 53), "html", null, true);
        yield " min</span>
        </div>
    </div>

    ";
        // line 57
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 57, $this->source); })()), "imageUrl", [], "any", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 58
            yield "    <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 58, $this->source); })()), "imageUrl", [], "any", false, false, false, 58), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 58, $this->source); })()), "title", [], "any", false, false, false, 58), "html", null, true);
            yield "\"
         style=\"width:100%;height:220px;object-fit:cover;border-radius:var(--radius-lg);margin-bottom:1.5rem;\" class=\"fade-in-up\">
    ";
        }
        // line 61
        yield "
    ";
        // line 63
        yield "    <div style=\"background:var(--green-mint);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1.5rem;border-left:4px solid var(--green-primary);\" class=\"fade-in-up\">
        <p style=\"font-weight:600;color:var(--text-dark);line-height:1.7;\">";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 64, $this->source); })()), "description", [], "any", false, false, false, 64), "html", null, true);
        yield "</p>
    </div>

    ";
        // line 68
        yield "    <div class=\"exercise-timer fade-in-up\">
        <div style=\"font-size:.9rem;opacity:.85;margin-bottom:.5rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;\">
            ⏱ Minuteur
        </div>
        <div class=\"timer-display\" id=\"timerDisplay\">";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf("%02d", CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 72, $this->source); })()), "durationMinutes", [], "any", false, false, false, 72)), "html", null, true);
        yield ":00</div>
        <div class=\"timer-label\" id=\"timerLabel\">Appuyez sur Démarrer pour commencer</div>
        <div class=\"timer-btns\">
            <button class=\"timer-btn\" id=\"timerStart\" onclick=\"startTimer()\">▶ Démarrer</button>
            <button class=\"timer-btn\" id=\"timerPause\" onclick=\"pauseTimer()\" style=\"display:none;\">⏸ Pause</button>
            <button class=\"timer-btn\" onclick=\"resetTimer()\">↺ Réinitialiser</button>
        </div>
    </div>

    ";
        // line 82
        yield "    <div class=\"section fade-in-up\">
        <h2 class=\"section-title\">📋 Instructions</h2>
        <div class=\"step-list\" id=\"stepList\">
            ";
        // line 85
        $context["steps"] = Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 85, $this->source); })()), "instructions", [], "any", false, false, false, 85), "
");
        // line 86
        yield "            ";
        $context["stepNum"] = 0;
        // line 87
        yield "            ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["steps"]) || array_key_exists("steps", $context) ? $context["steps"] : (function () { throw new RuntimeError('Variable "steps" does not exist.', 87, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["step"]) {
            // line 88
            yield "                ";
            if ((($tmp = Twig\Extension\CoreExtension::trim($context["step"])) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 89
                yield "                    ";
                $context["stepNum"] = ((isset($context["stepNum"]) || array_key_exists("stepNum", $context) ? $context["stepNum"] : (function () { throw new RuntimeError('Variable "stepNum" does not exist.', 89, $this->source); })()) + 1);
                // line 90
                yield "                    <div class=\"step-item ";
                if (((isset($context["stepNum"]) || array_key_exists("stepNum", $context) ? $context["stepNum"] : (function () { throw new RuntimeError('Variable "stepNum" does not exist.', 90, $this->source); })()) == 1)) {
                    yield "current";
                }
                yield "\" id=\"step-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["stepNum"]) || array_key_exists("stepNum", $context) ? $context["stepNum"] : (function () { throw new RuntimeError('Variable "stepNum" does not exist.', 90, $this->source); })()), "html", null, true);
                yield "\">
                        <div class=\"step-number\">";
                // line 91
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["stepNum"]) || array_key_exists("stepNum", $context) ? $context["stepNum"] : (function () { throw new RuntimeError('Variable "stepNum" does not exist.', 91, $this->source); })()), "html", null, true);
                yield "</div>
                        <div style=\"flex:1;line-height:1.6;\">";
                // line 92
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::trim($context["step"]), "html", null, true);
                yield "</div>
                    </div>
                ";
            }
            // line 95
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['step'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 96
        yield "        </div>
    </div>

    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem;\" class=\"fade-in-up\">
        <a href=\"";
        // line 100
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
        yield "\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">← Tous les exercices</a>
        ";
        // line 101
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 101, $this->source); })()), "user", [], "any", false, false, false, 101)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 102
            yield "        <a href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan");
            yield "\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">📊 Mon bilan</a>
        ";
        }
        // line 104
        yield "    </div>

</div>

";
        // line 108
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 109
        yield "<script>
const totalSeconds = ";
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["exercise"]) || array_key_exists("exercise", $context) ? $context["exercise"] : (function () { throw new RuntimeError('Variable "exercise" does not exist.', 110, $this->source); })()), "durationMinutes", [], "any", false, false, false, 110), "html", null, true);
        yield " * 60;
let remaining = totalSeconds;
let interval  = null;
let stepIndex = 1;

const steps = document.querySelectorAll('.step-item');
const display = document.getElementById('timerDisplay');
const label   = document.getElementById('timerLabel');
const btnStart = document.getElementById('timerStart');
const btnPause = document.getElementById('timerPause');

function formatTime(s) {
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return String(m).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
}

function startTimer() {
    btnStart.style.display = 'none';
    btnPause.style.display = '';
    label.textContent = 'En cours…';
    interval = setInterval(() => {
        remaining--;
        display.textContent = formatTime(remaining);
        // Advance step roughly every (total/steps) seconds
        const stepDur = Math.floor(totalSeconds / steps.length);
        const elapsed = totalSeconds - remaining;
        const newStep = Math.min(Math.floor(elapsed / stepDur) + 1, steps.length);
        if (newStep !== stepIndex) {
            stepIndex = newStep;
            steps.forEach((s,i) => s.classList.toggle('current', i === stepIndex - 1));
            document.getElementById('step-'+stepIndex)?.scrollIntoView({behavior:'smooth',block:'nearest'});
        }
        if (remaining <= 0) {
            clearInterval(interval);
            display.textContent = '00:00';
            label.textContent = '✅ Exercice terminé ! Bravo !';
            btnPause.style.display = 'none';
            btnStart.style.display = '';
            btnStart.textContent = '▶ Recommencer';
        }
    }, 1000);
}

function pauseTimer() {
    clearInterval(interval);
    btnPause.style.display = 'none';
    btnStart.style.display = '';
    btnStart.textContent = '▶ Reprendre';
    label.textContent = 'En pause';
}

function resetTimer() {
    clearInterval(interval);
    remaining = totalSeconds;
    display.textContent = formatTime(remaining);
    label.textContent = 'Appuyez sur Démarrer pour commencer';
    btnStart.style.display = '';
    btnStart.textContent = '▶ Démarrer';
    btnPause.style.display = 'none';
    stepIndex = 1;
    steps.forEach((s,i) => s.classList.toggle('current', i === 0));
}
</script>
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
        return "exercise/show.html.twig";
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
        return array (  335 => 110,  332 => 109,  309 => 108,  303 => 104,  297 => 102,  295 => 101,  291 => 100,  285 => 96,  279 => 95,  273 => 92,  269 => 91,  260 => 90,  257 => 89,  254 => 88,  249 => 87,  246 => 86,  243 => 85,  238 => 82,  226 => 72,  220 => 68,  214 => 64,  211 => 63,  208 => 61,  199 => 58,  197 => 57,  190 => 53,  184 => 52,  180 => 51,  175 => 49,  168 => 47,  164 => 45,  160 => 42,  147 => 41,  103 => 6,  90 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ exercise.title }} – CESIZen{% endblock %}

{% block stylesheets %}
<style>
.exercise-timer {
    background:linear-gradient(135deg,var(--green-primary),var(--green-dark));
    color:white; border-radius:var(--radius-lg); padding:1.5rem;
    text-align:center; margin-bottom:1.5rem;
}
.timer-display { font-size:3.5rem; font-weight:900; font-variant-numeric:tabular-nums; letter-spacing:2px; }
.timer-label   { font-size:.9rem; opacity:.8; margin-top:.25rem; }
.timer-btns    { display:flex; gap:.75rem; justify-content:center; margin-top:1.25rem; }
.timer-btn {
    padding:.6rem 1.4rem; border-radius:var(--radius-sm); border:2px solid white;
    background:transparent; color:white; font-weight:700; cursor:pointer;
    transition:all .2s;
}
.timer-btn:hover, .timer-btn.active { background:white; color:var(--green-dark); }

.step-list { display:flex; flex-direction:column; gap:.75rem; }
.step-item {
    display:flex; gap:1rem; align-items:flex-start;
    background:white; border-radius:var(--radius-md);
    padding:1rem; box-shadow:var(--shadow-sm);
    border-left:4px solid var(--green-light);
    transition:border-color .3s;
}
.step-item.current { border-left-color:var(--green-primary); background:var(--green-mint); }
.step-number {
    min-width:32px; height:32px; border-radius:50%;
    background:var(--green-light); color:var(--green-dark);
    display:flex; align-items:center; justify-content:center;
    font-weight:900; font-size:.85rem;
}
.step-item.current .step-number { background:var(--green-primary); color:white; }
</style>
{% endblock %}

{% block body %}
<div class=\"container\" style=\"max-width:700px; padding-top:1.5rem;\">

    {# Header #}
    <div style=\"margin-bottom:1.25rem;\" class=\"fade-in-up\">
        <nav style=\"font-size:.8rem;color:var(--text-muted);margin-bottom:.75rem;\">
            <a href=\"{{ path('app_exercises') }}\">Exercices</a> › {{ exercise.title }}
        </nav>
        <h1 style=\"font-size:1.5rem;font-weight:900;color:var(--green-dark);\">{{ exercise.title }}</h1>
        <div style=\"display:flex;gap:.6rem;flex-wrap:wrap;margin-top:.5rem;\">
            <span class=\"exercise-type-badge\">{{ exercise.typeLabel }}</span>
            <span class=\"difficulty-badge {{ exercise.difficulty }}\">{{ exercise.difficulty|capitalize }}</span>
            <span style=\"font-size:.8rem;color:var(--text-muted);padding:.2rem .5rem;\">⏱ {{ exercise.durationMinutes }} min</span>
        </div>
    </div>

    {% if exercise.imageUrl %}
    <img src=\"{{ exercise.imageUrl }}\" alt=\"{{ exercise.title }}\"
         style=\"width:100%;height:220px;object-fit:cover;border-radius:var(--radius-lg);margin-bottom:1.5rem;\" class=\"fade-in-up\">
    {% endif %}

    {# Description #}
    <div style=\"background:var(--green-mint);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1.5rem;border-left:4px solid var(--green-primary);\" class=\"fade-in-up\">
        <p style=\"font-weight:600;color:var(--text-dark);line-height:1.7;\">{{ exercise.description }}</p>
    </div>

    {# Timer #}
    <div class=\"exercise-timer fade-in-up\">
        <div style=\"font-size:.9rem;opacity:.85;margin-bottom:.5rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;\">
            ⏱ Minuteur
        </div>
        <div class=\"timer-display\" id=\"timerDisplay\">{{ '%02d'|format(exercise.durationMinutes) }}:00</div>
        <div class=\"timer-label\" id=\"timerLabel\">Appuyez sur Démarrer pour commencer</div>
        <div class=\"timer-btns\">
            <button class=\"timer-btn\" id=\"timerStart\" onclick=\"startTimer()\">▶ Démarrer</button>
            <button class=\"timer-btn\" id=\"timerPause\" onclick=\"pauseTimer()\" style=\"display:none;\">⏸ Pause</button>
            <button class=\"timer-btn\" onclick=\"resetTimer()\">↺ Réinitialiser</button>
        </div>
    </div>

    {# Instructions #}
    <div class=\"section fade-in-up\">
        <h2 class=\"section-title\">📋 Instructions</h2>
        <div class=\"step-list\" id=\"stepList\">
            {% set steps = exercise.instructions|split('\\n') %}
            {% set stepNum = 0 %}
            {% for step in steps %}
                {% if step|trim %}
                    {% set stepNum = stepNum + 1 %}
                    <div class=\"step-item {% if stepNum == 1 %}current{% endif %}\" id=\"step-{{ stepNum }}\">
                        <div class=\"step-number\">{{ stepNum }}</div>
                        <div style=\"flex:1;line-height:1.6;\">{{ step|trim }}</div>
                    </div>
                {% endif %}
            {% endfor %}
        </div>
    </div>

    <div style=\"display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem;\" class=\"fade-in-up\">
        <a href=\"{{ path('app_exercises') }}\" class=\"btn btn-outline\" style=\"flex:1;text-align:center;\">← Tous les exercices</a>
        {% if app.user %}
        <a href=\"{{ path('app_bilan') }}\" class=\"btn btn-primary\" style=\"flex:1;text-align:center;\">📊 Mon bilan</a>
        {% endif %}
    </div>

</div>

{% block javascripts %}
<script>
const totalSeconds = {{ exercise.durationMinutes }} * 60;
let remaining = totalSeconds;
let interval  = null;
let stepIndex = 1;

const steps = document.querySelectorAll('.step-item');
const display = document.getElementById('timerDisplay');
const label   = document.getElementById('timerLabel');
const btnStart = document.getElementById('timerStart');
const btnPause = document.getElementById('timerPause');

function formatTime(s) {
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return String(m).padStart(2,'0') + ':' + String(sec).padStart(2,'0');
}

function startTimer() {
    btnStart.style.display = 'none';
    btnPause.style.display = '';
    label.textContent = 'En cours…';
    interval = setInterval(() => {
        remaining--;
        display.textContent = formatTime(remaining);
        // Advance step roughly every (total/steps) seconds
        const stepDur = Math.floor(totalSeconds / steps.length);
        const elapsed = totalSeconds - remaining;
        const newStep = Math.min(Math.floor(elapsed / stepDur) + 1, steps.length);
        if (newStep !== stepIndex) {
            stepIndex = newStep;
            steps.forEach((s,i) => s.classList.toggle('current', i === stepIndex - 1));
            document.getElementById('step-'+stepIndex)?.scrollIntoView({behavior:'smooth',block:'nearest'});
        }
        if (remaining <= 0) {
            clearInterval(interval);
            display.textContent = '00:00';
            label.textContent = '✅ Exercice terminé ! Bravo !';
            btnPause.style.display = 'none';
            btnStart.style.display = '';
            btnStart.textContent = '▶ Recommencer';
        }
    }, 1000);
}

function pauseTimer() {
    clearInterval(interval);
    btnPause.style.display = 'none';
    btnStart.style.display = '';
    btnStart.textContent = '▶ Reprendre';
    label.textContent = 'En pause';
}

function resetTimer() {
    clearInterval(interval);
    remaining = totalSeconds;
    display.textContent = formatTime(remaining);
    label.textContent = 'Appuyez sur Démarrer pour commencer';
    btnStart.style.display = '';
    btnStart.textContent = '▶ Démarrer';
    btnPause.style.display = 'none';
    stepIndex = 1;
    steps.forEach((s,i) => s.classList.toggle('current', i === 0));
}
</script>
{% endblock %}
{% endblock %}
", "exercise/show.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\exercise\\show.html.twig");
    }
}
