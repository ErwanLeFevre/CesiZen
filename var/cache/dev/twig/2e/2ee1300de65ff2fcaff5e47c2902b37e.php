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

/* bilan/questionnaire.html.twig */
class __TwigTemplate_2e7266107aebda28f796e9cbbb542d73 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/questionnaire.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "bilan/questionnaire.html.twig"));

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

        yield "Questionnaire Bilan – CESIZen";
        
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
.questionnaire-wrap { max-width:680px; margin:0 auto; padding:1.5rem 1rem; }
.progress-bar-wrap  { background:var(--green-light); border-radius:20px; height:10px; margin-bottom:2rem; overflow:hidden; }
.progress-bar-fill  { height:100%; background:linear-gradient(90deg,var(--green-primary),var(--yellow-primary)); border-radius:20px; transition:width .4s ease; }

/* ── Étapes ─────────────────────────────────────────────── */
.step { display:none; }
.step.active { display:block; animation:slideIn .3s ease; }
@keyframes slideIn { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }

.step-card { background:white; border-radius:var(--radius-lg); padding:2rem; box-shadow:var(--shadow-md); }
.step-title { font-size:1.15rem; font-weight:900; color:var(--green-dark); margin-bottom:1.25rem; }
.step-subtitle { font-size:.85rem; color:var(--text-muted); margin-bottom:1.25rem; }

/* ── Cases à cocher événements ──────────────────────────── */
.event-grid { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
@media(max-width:500px){ .event-grid { grid-template-columns:1fr; } }

.event-label {
    display:flex; align-items:center; gap:.6rem;
    background:var(--green-mint); border:2px solid transparent;
    border-radius:var(--radius-sm); padding:.7rem .9rem;
    cursor:pointer; transition:all .2s; font-size:.85rem; font-weight:600;
}
.event-label:hover { border-color:var(--green-primary); }
.event-label input { accent-color:var(--green-primary); width:16px; height:16px; flex-shrink:0; }
.event-label.checked { border-color:var(--green-primary); background:var(--green-light); }

/* ── Articles / exercices déjà faits ────────────────────── */
.resource-grid { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
@media(max-width:500px){ .resource-grid { grid-template-columns:1fr; } }

.resource-label {
    display:flex; align-items:center; gap:.6rem;
    background:white; border:2px solid var(--border-color);
    border-radius:var(--radius-sm); padding:.65rem .85rem;
    cursor:pointer; transition:all .2s; font-size:.82rem; font-weight:600;
}
.resource-label:hover { border-color:var(--yellow-primary); }
.resource-label input { accent-color:var(--yellow-primary); width:16px; height:16px; flex-shrink:0; }
.resource-label.checked { border-color:var(--yellow-primary); background:var(--yellow-light); }

/* ── Résultat overlay ───────────────────────────────────── */
.result-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:200; align-items:center; justify-content:center; }
.result-overlay.show { display:flex; }
.result-card {
    background:white; border-radius:var(--radius-lg); padding:2.5rem;
    max-width:480px; width:90%; text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,.3);
    animation:popIn .4s cubic-bezier(.34,1.56,.64,1);
}
@keyframes popIn { from{opacity:0;transform:scale(.8)} to{opacity:1;transform:scale(1)} }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 60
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

        // line 61
        yield "<div class=\"questionnaire-wrap fade-in-up\">

    <div style=\"text-align:center;margin-bottom:1.75rem;\">
        <h1 style=\"font-size:1.5rem;font-weight:900;color:var(--green-dark);\">🧠 Questionnaire Bilan Stress</h1>
        <p style=\"color:var(--text-muted);font-size:.9rem;\">3 étapes pour évaluer votre niveau de stress avec précision.</p>
    </div>

    ";
        // line 69
        yield "    <div class=\"progress-bar-wrap\">
        <div class=\"progress-bar-fill\" id=\"progressFill\" style=\"width:0%\"></div>
    </div>
    <div style=\"text-align:right;font-size:.8rem;color:var(--text-muted);margin-top:-.75rem;margin-bottom:1.25rem;\">
        Étape <span id=\"stepLabel\">1</span> / 3
    </div>

    ";
        // line 77
        yield "    <div class=\"step active\" id=\"step-1\">
        <div class=\"step-card\">
            <div class=\"step-title\">⚡ Étape 1 – Événements récents</div>
            <div class=\"step-subtitle\">Cochez les événements que vous avez vécus ces 6 derniers mois.</div>

            <div class=\"event-grid\">
                ";
        // line 83
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["questions"]) || array_key_exists("questions", $context) ? $context["questions"] : (function () { throw new RuntimeError('Variable "questions" does not exist.', 83, $this->source); })()));
        foreach ($context['_seq'] as $context["id"] => $context["q"]) {
            // line 84
            yield "                <label class=\"event-label\" id=\"label-event-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"event[";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "]\"
                           value=\"";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield "\"
                           data-points=\"";
            // line 87
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["q"], "points", [], "any", false, false, false, 87), "html", null, true);
            yield "\"
                           onchange=\"updateEventLabel(";
            // line 88
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["id"], "html", null, true);
            yield ", this)\">
                    <span>";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["q"], "libelle", [], "any", false, false, false, 89), "html", null, true);
            yield "</span>
                </label>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['id'], $context['q'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 92
        yield "            </div>

            <div style=\"display:flex;justify-content:flex-end;margin-top:1.5rem;\">
                <button class=\"btn btn-primary\" onclick=\"goStep(2)\">Étape suivante →</button>
            </div>
        </div>
    </div>

    ";
        // line 101
        yield "    <div class=\"step\" id=\"step-2\">
        <div class=\"step-card\">
            <div class=\"step-title\">🧘 Étape 2 – Exercices réalisés</div>
            <div class=\"step-subtitle\">Avez-vous pratiqué ces exercices récemment ? (optionnel)</div>

            ";
        // line 106
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["exercicesRecents"]) || array_key_exists("exercicesRecents", $context) ? $context["exercicesRecents"] : (function () { throw new RuntimeError('Variable "exercicesRecents" does not exist.', 106, $this->source); })())) > 0)) {
            // line 107
            yield "            <div class=\"resource-grid\">
                ";
            // line 108
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["exercicesRecents"]) || array_key_exists("exercicesRecents", $context) ? $context["exercicesRecents"] : (function () { throw new RuntimeError('Variable "exercicesRecents" does not exist.', 108, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["ex"]) {
                // line 109
                yield "                <label class=\"resource-label\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"exercice[]\"
                           value=\"";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ex"], "id", [], "any", false, false, false, 111), "html", null, true);
                yield "\"
                           data-reduction=\"";
                // line 112
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ex"], "pointReduction", [], "any", false, false, false, 112), "html", null, true);
                yield "\">
                    <div>
                        <div>";
                // line 114
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ex"], "titre", [], "any", false, false, false, 114), "html", null, true);
                yield "</div>
                        <div style=\"font-size:.75rem;color:var(--text-muted);\">
                            -";
                // line 116
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ex"], "pointReduction", [], "any", false, false, false, 116), "html", null, true);
                yield " pts · ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ex"], "duree", [], "any", false, false, false, 116), "html", null, true);
                yield " min
                        </div>
                    </div>
                </label>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ex'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 121
            yield "            </div>
            ";
        } else {
            // line 123
            yield "            <p style=\"color:var(--text-muted);text-align:center;padding:2rem;\">
                Aucun exercice disponible pour le moment.
            </p>
            ";
        }
        // line 127
        yield "
            <div style=\"display:flex;gap:.75rem;justify-content:space-between;margin-top:1.5rem;\">
                <button class=\"btn btn-outline\" onclick=\"goStep(1)\">← Précédent</button>
                <button class=\"btn btn-primary\" onclick=\"goStep(3)\">Étape suivante →</button>
            </div>
        </div>
    </div>

    ";
        // line 136
        yield "    <div class=\"step\" id=\"step-3\">
        <div class=\"step-card\">
            <div class=\"step-title\">📰 Étape 3 – Articles lus</div>
            <div class=\"step-subtitle\">Avez-vous lu ces articles récemment ? (optionnel)</div>

            ";
        // line 141
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["articlesRecents"]) || array_key_exists("articlesRecents", $context) ? $context["articlesRecents"] : (function () { throw new RuntimeError('Variable "articlesRecents" does not exist.', 141, $this->source); })())) > 0)) {
            // line 142
            yield "            <div class=\"resource-grid\">
                ";
            // line 143
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["articlesRecents"]) || array_key_exists("articlesRecents", $context) ? $context["articlesRecents"] : (function () { throw new RuntimeError('Variable "articlesRecents" does not exist.', 143, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["art"]) {
                // line 144
                yield "                <label class=\"resource-label\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"article[]\"
                           value=\"";
                // line 146
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["art"], "id", [], "any", false, false, false, 146), "html", null, true);
                yield "\"
                           data-reduction=\"";
                // line 147
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["art"], "pointReduction", [], "any", false, false, false, 147), "html", null, true);
                yield "\">
                    <div>
                        <div>";
                // line 149
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["art"], "titre", [], "any", false, false, false, 149), "html", null, true);
                yield "</div>
                        <div style=\"font-size:.75rem;color:var(--text-muted);\">
                            -";
                // line 151
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["art"], "pointReduction", [], "any", false, false, false, 151), "html", null, true);
                yield " pts · ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["art"], "duree", [], "any", false, false, false, 151), "html", null, true);
                yield " min
                        </div>
                    </div>
                </label>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['art'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 156
            yield "            </div>
            ";
        } else {
            // line 158
            yield "            <p style=\"color:var(--text-muted);text-align:center;padding:2rem;\">
                Aucun article disponible pour le moment.
            </p>
            ";
        }
        // line 162
        yield "
            <div class=\"form-group\" style=\"margin-top:1.25rem;\">
                <label class=\"form-label\" for=\"notes\">📝 Notes personnelles (optionnel)</label>
                <textarea id=\"notes\" rows=\"2\" class=\"form-control\"
                          placeholder=\"Comment vous sentez-vous en ce moment ?\"></textarea>
            </div>

            <div style=\"display:flex;gap:.75rem;justify-content:space-between;margin-top:1.5rem;\">
                <button class=\"btn btn-outline\" onclick=\"goStep(2)\">← Précédent</button>
                <button class=\"btn btn-primary\" id=\"submitBtn\" onclick=\"submitBilan()\">
                    📊 Calculer mon score
                </button>
            </div>
        </div>
    </div>

</div>";
        // line 179
        yield "
";
        // line 181
        yield "<div class=\"result-overlay\" id=\"resultOverlay\">
    <div class=\"result-card\">
        <div style=\"font-size:3.5rem;margin-bottom:.5rem;\" id=\"resultEmoji\">📊</div>
        <h2 style=\"font-weight:900;font-size:1.25rem;margin-bottom:.25rem;\">Mon Score Stress</h2>
        <div id=\"resultScore\" style=\"font-size:3rem;font-weight:900;margin:.25rem 0;\"></div>
        <span id=\"resultBadge\" style=\"display:inline-block;padding:.4rem 1.2rem;border-radius:20px;color:white;font-weight:900;font-size:.9rem;margin-bottom:1rem;\"></span>
        <p id=\"resultAdvice\" style=\"font-size:.875rem;color:var(--text-muted);line-height:1.6;text-align:left;margin-bottom:1.5rem;\"></p>
        <div style=\"display:flex;gap:.75rem;flex-direction:column;\">
            <a id=\"resultLink\" href=\"#\" class=\"btn btn-primary btn-full\">Voir mon bilan complet</a>
            <a href=\"";
        // line 190
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_exercises");
        yield "\" class=\"btn btn-yellow btn-full\">🧘 Exercices recommandés</a>
        </div>
    </div>
</div>

";
        // line 195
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

        // line 196
        yield "<script>
const TOTAL_STEPS = 3;
let currentStep = 1;

function goStep(n) {
    document.getElementById('step-' + currentStep).classList.remove('active');
    currentStep = n;
    document.getElementById('step-' + n).classList.add('active');
    document.getElementById('stepLabel').textContent = n;
    document.getElementById('progressFill').style.width = (((n-1) / TOTAL_STEPS) * 100) + '%';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function toggleLabel(label) {
    setTimeout(() => {
        const checked = label.querySelector('input')?.checked;
        label.classList.toggle('checked', !!checked);
    }, 0);
}

function updateEventLabel(id, input) {
    document.getElementById('label-event-' + id)?.classList.toggle('checked', input.checked);
}

async function submitBilan() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = '⏳ Calcul en cours…';

    // Collecte événements cochés
    const evenements = {};
    document.querySelectorAll('input[name^=\"event\"]:checked').forEach(el => {
        evenements[el.value] = true;
    });

    // Collecte exercices cochés
    const exerciceIds = [...document.querySelectorAll('input[name=\"exercice[]\"]:checked')].map(e => parseInt(e.value));

    // Collecte articles cochés
    const articleIds = [...document.querySelectorAll('input[name=\"article[]\"]:checked')].map(e => parseInt(e.value));

    const notes = document.getElementById('notes').value;

    try {
        const resp = await fetch('";
        // line 240
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_bilan_submit");
        yield "', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ evenements, exerciceIds, articleIds, notes })
        });

        const data = await resp.json();

        if (data.error) {
            alert('Erreur : ' + data.error);
            btn.disabled = false;
            btn.textContent = '📊 Calculer mon score';
            return;
        }

        // Afficher l'overlay résultat
        document.getElementById('progressFill').style.width = '100%';
        document.getElementById('resultScore').textContent = data.scoreCalcule + ' / 100';
        document.getElementById('resultScore').style.color = data.couleur;
        document.getElementById('resultBadge').textContent = data.stresseLibelle;
        document.getElementById('resultBadge').style.background = data.couleur;
        document.getElementById('resultAdvice').textContent = (data.commentaire || '').split('\\n')[0];
        document.getElementById('resultLink').href = data.redirectUrl;

        const emojis = { faible: '😌', modéré: '😐', élevé: '😟', critique: '😰' };
        document.getElementById('resultEmoji').textContent = emojis[data.stresseLevel] || '📊';

        document.getElementById('resultOverlay').classList.add('show');

    } catch(e) {
        alert('Une erreur est survenue. Veuillez réessayer.');
        btn.disabled = false;
        btn.textContent = '📊 Calculer mon score';
    }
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
        return "bilan/questionnaire.html.twig";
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
        return array (  482 => 240,  436 => 196,  413 => 195,  405 => 190,  394 => 181,  391 => 179,  373 => 162,  367 => 158,  363 => 156,  350 => 151,  345 => 149,  340 => 147,  336 => 146,  332 => 144,  328 => 143,  325 => 142,  323 => 141,  316 => 136,  306 => 127,  300 => 123,  296 => 121,  283 => 116,  278 => 114,  273 => 112,  269 => 111,  265 => 109,  261 => 108,  258 => 107,  256 => 106,  249 => 101,  239 => 92,  230 => 89,  226 => 88,  222 => 87,  218 => 86,  214 => 85,  209 => 84,  205 => 83,  197 => 77,  188 => 69,  179 => 61,  166 => 60,  102 => 5,  89 => 4,  66 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}Questionnaire Bilan – CESIZen{% endblock %}

{% block stylesheets %}
<style>
.questionnaire-wrap { max-width:680px; margin:0 auto; padding:1.5rem 1rem; }
.progress-bar-wrap  { background:var(--green-light); border-radius:20px; height:10px; margin-bottom:2rem; overflow:hidden; }
.progress-bar-fill  { height:100%; background:linear-gradient(90deg,var(--green-primary),var(--yellow-primary)); border-radius:20px; transition:width .4s ease; }

/* ── Étapes ─────────────────────────────────────────────── */
.step { display:none; }
.step.active { display:block; animation:slideIn .3s ease; }
@keyframes slideIn { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }

.step-card { background:white; border-radius:var(--radius-lg); padding:2rem; box-shadow:var(--shadow-md); }
.step-title { font-size:1.15rem; font-weight:900; color:var(--green-dark); margin-bottom:1.25rem; }
.step-subtitle { font-size:.85rem; color:var(--text-muted); margin-bottom:1.25rem; }

/* ── Cases à cocher événements ──────────────────────────── */
.event-grid { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
@media(max-width:500px){ .event-grid { grid-template-columns:1fr; } }

.event-label {
    display:flex; align-items:center; gap:.6rem;
    background:var(--green-mint); border:2px solid transparent;
    border-radius:var(--radius-sm); padding:.7rem .9rem;
    cursor:pointer; transition:all .2s; font-size:.85rem; font-weight:600;
}
.event-label:hover { border-color:var(--green-primary); }
.event-label input { accent-color:var(--green-primary); width:16px; height:16px; flex-shrink:0; }
.event-label.checked { border-color:var(--green-primary); background:var(--green-light); }

/* ── Articles / exercices déjà faits ────────────────────── */
.resource-grid { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
@media(max-width:500px){ .resource-grid { grid-template-columns:1fr; } }

.resource-label {
    display:flex; align-items:center; gap:.6rem;
    background:white; border:2px solid var(--border-color);
    border-radius:var(--radius-sm); padding:.65rem .85rem;
    cursor:pointer; transition:all .2s; font-size:.82rem; font-weight:600;
}
.resource-label:hover { border-color:var(--yellow-primary); }
.resource-label input { accent-color:var(--yellow-primary); width:16px; height:16px; flex-shrink:0; }
.resource-label.checked { border-color:var(--yellow-primary); background:var(--yellow-light); }

/* ── Résultat overlay ───────────────────────────────────── */
.result-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:200; align-items:center; justify-content:center; }
.result-overlay.show { display:flex; }
.result-card {
    background:white; border-radius:var(--radius-lg); padding:2.5rem;
    max-width:480px; width:90%; text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,.3);
    animation:popIn .4s cubic-bezier(.34,1.56,.64,1);
}
@keyframes popIn { from{opacity:0;transform:scale(.8)} to{opacity:1;transform:scale(1)} }
</style>
{% endblock %}

{% block body %}
<div class=\"questionnaire-wrap fade-in-up\">

    <div style=\"text-align:center;margin-bottom:1.75rem;\">
        <h1 style=\"font-size:1.5rem;font-weight:900;color:var(--green-dark);\">🧠 Questionnaire Bilan Stress</h1>
        <p style=\"color:var(--text-muted);font-size:.9rem;\">3 étapes pour évaluer votre niveau de stress avec précision.</p>
    </div>

    {# Progress bar #}
    <div class=\"progress-bar-wrap\">
        <div class=\"progress-bar-fill\" id=\"progressFill\" style=\"width:0%\"></div>
    </div>
    <div style=\"text-align:right;font-size:.8rem;color:var(--text-muted);margin-top:-.75rem;margin-bottom:1.25rem;\">
        Étape <span id=\"stepLabel\">1</span> / 3
    </div>

    {# ── ÉTAPE 1 : Événements stressants ──────────────────── #}
    <div class=\"step active\" id=\"step-1\">
        <div class=\"step-card\">
            <div class=\"step-title\">⚡ Étape 1 – Événements récents</div>
            <div class=\"step-subtitle\">Cochez les événements que vous avez vécus ces 6 derniers mois.</div>

            <div class=\"event-grid\">
                {% for id, q in questions %}
                <label class=\"event-label\" id=\"label-event-{{ id }}\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"event[{{ id }}]\"
                           value=\"{{ id }}\"
                           data-points=\"{{ q.points }}\"
                           onchange=\"updateEventLabel({{ id }}, this)\">
                    <span>{{ q.libelle }}</span>
                </label>
                {% endfor %}
            </div>

            <div style=\"display:flex;justify-content:flex-end;margin-top:1.5rem;\">
                <button class=\"btn btn-primary\" onclick=\"goStep(2)\">Étape suivante →</button>
            </div>
        </div>
    </div>

    {# ── ÉTAPE 2 : Exercices réalisés ─────────────────────── #}
    <div class=\"step\" id=\"step-2\">
        <div class=\"step-card\">
            <div class=\"step-title\">🧘 Étape 2 – Exercices réalisés</div>
            <div class=\"step-subtitle\">Avez-vous pratiqué ces exercices récemment ? (optionnel)</div>

            {% if exercicesRecents|length > 0 %}
            <div class=\"resource-grid\">
                {% for ex in exercicesRecents %}
                <label class=\"resource-label\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"exercice[]\"
                           value=\"{{ ex.id }}\"
                           data-reduction=\"{{ ex.pointReduction }}\">
                    <div>
                        <div>{{ ex.titre }}</div>
                        <div style=\"font-size:.75rem;color:var(--text-muted);\">
                            -{{ ex.pointReduction }} pts · {{ ex.duree }} min
                        </div>
                    </div>
                </label>
                {% endfor %}
            </div>
            {% else %}
            <p style=\"color:var(--text-muted);text-align:center;padding:2rem;\">
                Aucun exercice disponible pour le moment.
            </p>
            {% endif %}

            <div style=\"display:flex;gap:.75rem;justify-content:space-between;margin-top:1.5rem;\">
                <button class=\"btn btn-outline\" onclick=\"goStep(1)\">← Précédent</button>
                <button class=\"btn btn-primary\" onclick=\"goStep(3)\">Étape suivante →</button>
            </div>
        </div>
    </div>

    {# ── ÉTAPE 3 : Articles lus ───────────────────────────── #}
    <div class=\"step\" id=\"step-3\">
        <div class=\"step-card\">
            <div class=\"step-title\">📰 Étape 3 – Articles lus</div>
            <div class=\"step-subtitle\">Avez-vous lu ces articles récemment ? (optionnel)</div>

            {% if articlesRecents|length > 0 %}
            <div class=\"resource-grid\">
                {% for art in articlesRecents %}
                <label class=\"resource-label\" onclick=\"toggleLabel(this)\">
                    <input type=\"checkbox\" name=\"article[]\"
                           value=\"{{ art.id }}\"
                           data-reduction=\"{{ art.pointReduction }}\">
                    <div>
                        <div>{{ art.titre }}</div>
                        <div style=\"font-size:.75rem;color:var(--text-muted);\">
                            -{{ art.pointReduction }} pts · {{ art.duree }} min
                        </div>
                    </div>
                </label>
                {% endfor %}
            </div>
            {% else %}
            <p style=\"color:var(--text-muted);text-align:center;padding:2rem;\">
                Aucun article disponible pour le moment.
            </p>
            {% endif %}

            <div class=\"form-group\" style=\"margin-top:1.25rem;\">
                <label class=\"form-label\" for=\"notes\">📝 Notes personnelles (optionnel)</label>
                <textarea id=\"notes\" rows=\"2\" class=\"form-control\"
                          placeholder=\"Comment vous sentez-vous en ce moment ?\"></textarea>
            </div>

            <div style=\"display:flex;gap:.75rem;justify-content:space-between;margin-top:1.5rem;\">
                <button class=\"btn btn-outline\" onclick=\"goStep(2)\">← Précédent</button>
                <button class=\"btn btn-primary\" id=\"submitBtn\" onclick=\"submitBilan()\">
                    📊 Calculer mon score
                </button>
            </div>
        </div>
    </div>

</div>{# /.questionnaire-wrap #}

{# ── Overlay résultat ─────────────────────────────────── #}
<div class=\"result-overlay\" id=\"resultOverlay\">
    <div class=\"result-card\">
        <div style=\"font-size:3.5rem;margin-bottom:.5rem;\" id=\"resultEmoji\">📊</div>
        <h2 style=\"font-weight:900;font-size:1.25rem;margin-bottom:.25rem;\">Mon Score Stress</h2>
        <div id=\"resultScore\" style=\"font-size:3rem;font-weight:900;margin:.25rem 0;\"></div>
        <span id=\"resultBadge\" style=\"display:inline-block;padding:.4rem 1.2rem;border-radius:20px;color:white;font-weight:900;font-size:.9rem;margin-bottom:1rem;\"></span>
        <p id=\"resultAdvice\" style=\"font-size:.875rem;color:var(--text-muted);line-height:1.6;text-align:left;margin-bottom:1.5rem;\"></p>
        <div style=\"display:flex;gap:.75rem;flex-direction:column;\">
            <a id=\"resultLink\" href=\"#\" class=\"btn btn-primary btn-full\">Voir mon bilan complet</a>
            <a href=\"{{ path('app_exercises') }}\" class=\"btn btn-yellow btn-full\">🧘 Exercices recommandés</a>
        </div>
    </div>
</div>

{% block javascripts %}
<script>
const TOTAL_STEPS = 3;
let currentStep = 1;

function goStep(n) {
    document.getElementById('step-' + currentStep).classList.remove('active');
    currentStep = n;
    document.getElementById('step-' + n).classList.add('active');
    document.getElementById('stepLabel').textContent = n;
    document.getElementById('progressFill').style.width = (((n-1) / TOTAL_STEPS) * 100) + '%';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function toggleLabel(label) {
    setTimeout(() => {
        const checked = label.querySelector('input')?.checked;
        label.classList.toggle('checked', !!checked);
    }, 0);
}

function updateEventLabel(id, input) {
    document.getElementById('label-event-' + id)?.classList.toggle('checked', input.checked);
}

async function submitBilan() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = '⏳ Calcul en cours…';

    // Collecte événements cochés
    const evenements = {};
    document.querySelectorAll('input[name^=\"event\"]:checked').forEach(el => {
        evenements[el.value] = true;
    });

    // Collecte exercices cochés
    const exerciceIds = [...document.querySelectorAll('input[name=\"exercice[]\"]:checked')].map(e => parseInt(e.value));

    // Collecte articles cochés
    const articleIds = [...document.querySelectorAll('input[name=\"article[]\"]:checked')].map(e => parseInt(e.value));

    const notes = document.getElementById('notes').value;

    try {
        const resp = await fetch('{{ path(\"app_bilan_submit\") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ evenements, exerciceIds, articleIds, notes })
        });

        const data = await resp.json();

        if (data.error) {
            alert('Erreur : ' + data.error);
            btn.disabled = false;
            btn.textContent = '📊 Calculer mon score';
            return;
        }

        // Afficher l'overlay résultat
        document.getElementById('progressFill').style.width = '100%';
        document.getElementById('resultScore').textContent = data.scoreCalcule + ' / 100';
        document.getElementById('resultScore').style.color = data.couleur;
        document.getElementById('resultBadge').textContent = data.stresseLibelle;
        document.getElementById('resultBadge').style.background = data.couleur;
        document.getElementById('resultAdvice').textContent = (data.commentaire || '').split('\\n')[0];
        document.getElementById('resultLink').href = data.redirectUrl;

        const emojis = { faible: '😌', modéré: '😐', élevé: '😟', critique: '😰' };
        document.getElementById('resultEmoji').textContent = emojis[data.stresseLevel] || '📊';

        document.getElementById('resultOverlay').classList.add('show');

    } catch(e) {
        alert('Une erreur est survenue. Veuillez réessayer.');
        btn.disabled = false;
        btn.textContent = '📊 Calculer mon score';
    }
}
</script>
{% endblock %}
{% endblock %}
", "bilan/questionnaire.html.twig", "C:\\wamp64\\www\\cesizen\\templates\\bilan\\questionnaire.html.twig");
    }
}
