<?php
namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Reclamation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReclamationController extends Controller
{
    private function owner(Reclamation $reclamation): void
    {
        abort_unless(auth()->user()->estDemandeur() && (int)$reclamation->user_id === (int)auth()->id(), 403);
    }
    private function editable(Reclamation $reclamation): void
    {
        $this->owner($reclamation);
        abort_unless($reclamation->statut === 'nouvelle' && !$reclamation->agent_id, 403);
    }
    private function categories()
    {
        return Categorie::accessibleA(auth()->user()->role)->orderBy('nom')->get();
    }
    public function index(Request $request)
    {
        $q = Reclamation::query()->where('reclamations.user_id', auth()->id())
            ->leftJoin('categories', 'categories.id', '=', 'reclamations.categorie_id')
            ->leftJoin('users as agents', 'agents.id', '=', 'reclamations.agent_id')
            ->select('reclamations.*', 'categories.nom as categorie_nom', 'agents.name as agent_nom', 'agents.prenom as agent_prenom');
        $search = trim((string)$request->input('search', ''));
        if ($search !== '') {
            $q->where(function ($q) use ($search) {
                $q->where('titre', 'like', '%'.$search.'%');
                if (preg_match('/^REC-(\d{4})-(\d+)$/i', $search, $m)) {
                    $q->orWhere(fn($q) => $q->whereYear('reclamations.created_at', $m[1])->where('reclamations.id', (int)$m[2]));
                } elseif (ctype_digit($search)) { $q->orWhere('reclamations.id', (int)$search); }
            });
        }
        if ($request->filled('categorie')) $q->where('categorie_id', $request->input('categorie'));
        if (in_array($request->input('statut'), ['nouvelle','en_cours','resolue','rejetee'], true)) $q->where('statut', $request->input('statut'));
        if (in_array($request->input('priorite'), ['basse','moyenne','haute'], true)) $q->where('reclamations.priorite', $request->input('priorite'));
        $counts = Reclamation::query()->where('user_id', auth()->id())->selectRaw('statut, COUNT(*) as total')->groupBy('statut')->pluck('total','statut');
        return view('reclamations.index', ['counts'=>$counts, 'reclamations'=>$q->orderByDesc('reclamations.created_at')->paginate(6)->withQueryString(), 'categories'=>$this->categories()]);
    }
    public function create() { return view('reclamations.create', ['categories'=>$this->categories()]); }
    private function validated(Request $request): array
    {
        // Seuls les types des catégories autorisées pour ce rôle sont acceptés
        $categories = $this->categories();
        $types = $categories->flatMap(fn ($c) => Categorie::TYPES[$c->nom] ?? [])->all();

        $data = $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string|max:1000',
            'type'         => ['required', 'string', Rule::in($types)],
            'priorite'     => 'required|in:basse,moyenne,haute',
            'piece_jointe' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'type.required' => 'Veuillez choisir un type de réclamation.',
            'type.in'       => "Ce type de réclamation n'est pas disponible pour votre compte.",
        ]);

        // La catégorie est déduite du type : l'utilisateur ne peut pas les mélanger
        $data['categorie_id'] = $categories
            ->first(fn ($c) => in_array($data['type'], Categorie::TYPES[$c->nom] ?? [], true))
            ->id;

        return $data;
    }
    private function history($id, string $action): void
    {
        DB::table('historiques')->insert(['reclamation_id'=>$id,'user_id'=>auth()->id(),'action'=>$action,'created_at'=>now(),'updated_at'=>now()]);
    }
    private function saveData(Request $request, ?Reclamation $existing = null): Reclamation
    {
        $data = $this->validated($request);
        $path = null;
        $file = $request->file('piece_jointe');
        if ($file) {
            $type = match($file->getMimeType()) {'application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png',default=>abort(422)};
            $path = $file->storeAs('reclamations', Str::uuid().'.'.$type, 'local');
            abort_unless($path, 500);
        }
        try {
            return DB::transaction(function () use ($existing,$data,$file,$path) {
                $r = $existing ? Reclamation::query()->lockForUpdate()->findOrFail($existing->id) : new Reclamation();
                if ($existing) $this->editable($r);
                else { $r->user_id=auth()->id(); $r->statut='nouvelle'; }
                foreach (['titre','type','description','categorie_id','priorite'] as $key) $r->$key=$data[$key];
                $r->save();
                if ($file) DB::table('pieces_jointes')->insert(['reclamation_id'=>$r->id,'nom_fichier'=>Str::limit(basename(str_replace('\\','/',$file->getClientOriginalName())),255,''),'chemin'=>$path,'type'=>pathinfo($path,PATHINFO_EXTENSION),'created_at'=>now(),'updated_at'=>now()]);
                $this->history($r->id,$existing?'Réclamation modifiée':'Réclamation soumise');
                if (!$existing) $r->notifierAdmins(auth()->user()); // l'admin reçoit la réclamation (cloche)
                return $r;
            });
        } catch (\Throwable $e) { if ($path) Storage::disk('local')->delete($path); throw $e; }
    }
    public function store(Request $request) { $this->saveData($request); return redirect()->route(auth()->user()->role.'.reclamations.index')->with('success','Réclamation soumise.'); }
    public function show(Reclamation $reclamation)
    {
        $this->owner($reclamation);
        $id=$reclamation->id;
        return view('reclamations.show', ['reclamation'=>$reclamation,'categorie'=>DB::table('categories')->find($reclamation->categorie_id),'pieces'=>DB::table('pieces_jointes')->where('reclamation_id',$id)->get(),'historiques'=>DB::table('historiques')->where('reclamation_id',$id)->orderBy('created_at')->get(),'commentaires'=>DB::table('commentaires')->join('users','users.id','=','commentaires.user_id')->where('reclamation_id',$id)->select('commentaires.*','users.name','users.prenom')->orderBy('commentaires.created_at')->get()]);
    }
    public function edit(Reclamation $reclamation) { $this->editable($reclamation); return view('reclamations.edit',['reclamation'=>$reclamation,'categories'=>$this->categories()]); }
    public function update(Request $request, Reclamation $reclamation) { $this->editable($reclamation); $this->saveData($request,$reclamation); return redirect()->route(auth()->user()->role.'.reclamations.show',$reclamation)->with('success','Réclamation modifiée.'); }
    public function destroy(Reclamation $reclamation)
    {
        $paths=DB::transaction(function () use ($reclamation) {
            $r=Reclamation::query()->lockForUpdate()->findOrFail($reclamation->id); $this->editable($r);
            $paths=DB::table('pieces_jointes')->where('reclamation_id',$r->id)->pluck('chemin');
            foreach (['pieces_jointes','commentaires','historiques'] as $table) DB::table($table)->where('reclamation_id',$r->id)->delete();
            $r->delete(); return $paths;
        });
        foreach ($paths as $path) if (str_starts_with($path,'reclamations/') && !str_contains($path,'..')) Storage::disk('local')->delete($path);
        return redirect()->route(auth()->user()->role.'.reclamations.index')->with('success','Réclamation supprimée.');
    }
    public function commenter(Request $request, Reclamation $reclamation)
    {
        $this->owner($reclamation); $data=$request->validate(['contenu'=>'required|string|max:2000']);
        DB::table('commentaires')->insert(['reclamation_id'=>$reclamation->id,'user_id'=>auth()->id(),'contenu'=>$data['contenu'],'est_reponse'=>false,'created_at'=>now(),'updated_at'=>now()]);
        return back()->with('success','Commentaire ajouté.');
    }
    public function telecharger(Reclamation $reclamation, int $piece)
    {
        $this->owner($reclamation);
        $p=DB::table('pieces_jointes')->where('reclamation_id',$reclamation->id)->where('id',$piece)->first();
        abort_unless($p && str_starts_with($p->chemin,'reclamations/') && !str_contains($p->chemin,'..') && Storage::disk('local')->exists($p->chemin),404);
        return Storage::disk('local')->download($p->chemin,basename(str_replace('\\','/',$p->nom_fichier)));
    }
}