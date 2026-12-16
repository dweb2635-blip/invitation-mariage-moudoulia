<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Country;
use App\Models\Mercery;
use App\Models\Product;
use App\Mail\FrenchMail;
use App\Models\Category;
use App\Models\YlCenter;
use App\Models\YlWilaya;
use App\Models\YlCommune;
use App\Models\MerceryOrder;
use Illuminate\Http\Request;
use App\Models\YlDeliveryFee;
use App\Models\MerceryCategory;
use App\Models\RequestImpression;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\RequestPersonalisation;
use Illuminate\Validation\ValidationException;
use Drsoft28\VisitorTracker\Models\VisitorTracker;


class PageController extends Controller
{
    public function home()
    {

        // $slides = Slide::all();
        $parent_categories = Category::where('parent_id', -1)->orderBy('order', 'asc')->get();
        $patrons = Product::where('home', true)->orderBy('order', 'asc')->get();

        $merceries = Mercery::orderBy('order', 'asc')->get();

        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);
            $categories = Category::orderBy('order', 'asc')->get();


        // dd($home);

        return view('pages.home', [
            // 'slides' => $slides,
            'parent_categories' => $parent_categories,
            'patrons' => $patrons,
            'merceries' => $merceries,
            'home' => $home,
                    'categories' => $categories

        ]);

        return view('pages.home', []);
    }


    public function patrons()
    {
        $categories = Category::orderBy('order', 'asc')->get();

        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);


        $query = Product::query()->orderBy('order', 'asc');

        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('name', 'like', '%' . $search . '%');
        } else if (request()->has('category') && !request()->has('subcategory')) {
            $category = Category::where('slug', request()->category)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id');
                $query->whereIn('category_id', $childIds);
            } else {
                $query->where('category_id', null);
            }
        } else if (request()->has('category') && request()->has('subcategory')) {
            $subcategory = Category::where('slug', request()->subcategory)->first();
            if ($subcategory) {
                $query->where('category_id', $subcategory->id);
            } else {
                $query->where('category_id', null);
            }
        }

        $patrons = $query->paginate(8);

$recentVisitor = VisitorTracker::visitorsWithinMinutes(5)
    ->where('ip', request()->ip())
    ->latest()
    ->first();

// Par défaut : on montre DZD et EURO
$showDZD = true;
$showEuro = true;

if ($recentVisitor && $recentVisitor->country_code != 'DZ') {
    // Hors Algérie → ne montrer que l'EURO
    $showDZD = false;
    $showEuro = true;
}


        return view('pages.patrons', [
            'patrons' => $patrons,
            'categories' => $categories,
                        'home' => $home,
                        'showDZD' => $showDZD,
    'showEuro' => $showEuro,

        ]);
    }
    
    
public function categorie($locale,$slug)
{
    $category = Category::where('slug', $slug)->firstOrFail();


$recentVisitor = VisitorTracker::visitorsWithinMinutes(5)
    ->where('ip', request()->ip())
    ->latest()
    ->first();

// Par défaut : on montre DZD et EURO
$showDZD = true;
$showEuro = true;

if ($recentVisitor && $recentVisitor->country_code != 'DZ') {
    // Hors Algérie → ne montrer que l'EURO
    $showDZD = false;
    $showEuro = true;
}

    $subcategories = $category->children()->orderBy('order', 'asc')->paginate(8);;



        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);

        $query = Product::query()->orderBy('order', 'asc');

        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('name', 'like', '%' . $search . '%');
        } else if (request()->has('category') && !request()->has('subcategory')) {
            $category = Category::where('slug', request()->category)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id');
                $query->whereIn('category_id', $childIds);
            } else {
                $query->where('category_id', null);
            }
        } else if (request()->has('category') && request()->has('subcategory')) {
            $subcategory = Category::where('slug', request()->subcategory)->first();
            if ($subcategory) {
                $query->where('category_id', $subcategory->id);
            } else {
                $query->where('category_id', null);
            }
        }

        $patrons = $query->paginate(8);
        $query = Product::query()->orderBy('order', 'asc');

    $categories = Category::orderBy('order', 'asc')->get();

    return view('pages.categorie', [
        'category' => $category,
        'patrons' => $patrons,
        'subcategories' => $subcategories,
        'categories' => $categories,
                    'home' => $home,
    'showDZD' => $showDZD,
    'showEuro' => $showEuro,

    ]);
}
    

    public function patron($locale,$slug)
    {
        $patron = Product::where('slug', $slug)->first();
        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);

        // $patron->price = 5000;

        $fileSizes = $patron->fileVariants()->where('product_variants.type', 'size')->get();
        $filePlanches = $patron->fileVariants()->where('product_variants.type', 'planche')->get();

        // dd($fileSizes, $filePlanches);

        $printSizes = $patron->printVariants()->where('product_variants.type', 'size')->get();
        $printPlanches = $patron->printVariants()->where('product_variants.type', 'planche')->get();

        $prototypeSizes = $patron->prototypeVariants()->where('product_variants.type', 'size')->get();
    $categories = Category::orderBy('order', 'asc')->get();


        // dd($fileSizes, $filePlanches, $printSizes, $printPlanches, $prototypeSizes);

        $yl_wilayas = YlWilaya::all();
        $yl_communes = YlCommune::orderBy('name', 'asc')->get();
        $yl_centers = YlCenter::all();
        $yl_fees = YlDeliveryFee::all();

        $countries = Country::all();
        // dd($countries);


        return view('pages.patron', [
            'patron' => $patron,
            'fileSizes' => $fileSizes,
            'filePlanches' => $filePlanches,
            'printSizes' => $printSizes,
            'printPlanches' => $printPlanches,
            'prototypeSizes' => $prototypeSizes,
            'yl_wilayas' => $yl_wilayas,
            'yl_communes' => $yl_communes,
            'yl_centers' => $yl_centers,
            'yl_fees' => $yl_fees,
            'countries' => $countries,
                    'categories' => $categories,
                                'home' => $home,


        ]);
    }

    public function order_patron(Request $request, $slug)
    {
        dd($request->all());
    }

    public function personalisation($locale)
    {
            $categories = Category::orderBy('order', 'asc')->get();
                    $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);


        return view('pages.personalisation', [
            'categories' => $categories,
                        'home' => $home,

        ]);
    }

    public function send_personalisation(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'instructions' => 'required|string',
                'files.*' => 'required|file|max:10240' // 10MB max per file
            ]);



            // Handle file uploads
            $uploadedFiles = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('personalisation', 'public');
                    $uploadedFiles[] = $path;
                }
            }

            // dd($uploadedFiles);

            // Create RequestPersonalisation record
            $personalisation = RequestPersonalisation::create([
                'fname' => $validatedData['fname'],
                'lname' => $validatedData['lname'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'instructions' => $validatedData['instructions'],
                'files' => json_encode($uploadedFiles),

            ]);

            // dd($personalisation);

            return redirect()->back()->with('success', 'Votre demande a été soumise avec succès.<br>تم إرسال طلبك بنجاح.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::channel('errors')->error('Personalisation request error', ['error' => $e]);
            // dd($e);
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la soumission.<br>حدث خطأ أثناء تقديم الطلب.');
        }
    }

    public function impression($locale)
    {
            $categories = Category::orderBy('order', 'asc')->get();
        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);

        return view('pages.impression', [
            'categories' => $categories,
                        'home' => $home,

        ]);
    }

    public function send_impression(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'instructions' => 'required|string',
                'files.*' => 'required|file|max:10240' // 10MB max per file
            ]);



            // Handle file uploads
            $uploadedFiles = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('personalisation', 'public');
                    $uploadedFiles[] = $path;
                }
            }

            // dd($uploadedFiles);

            // Create RequestPersonalisation record
            $impression = RequestImpression::create([
                'fname' => $validatedData['fname'],
                'lname' => $validatedData['lname'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'instructions' => $validatedData['instructions'],
                'files' => json_encode($uploadedFiles),

            ]);

            return redirect()->back()->with('success', 'Votre demande a été soumise avec succès.<br>تم إرسال طلبك بنجاح.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::channel('errors')->error('Personalisation request error', ['error' => $e]);
            dd($e);
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la soumission.<br>حدث خطأ أثناء تقديم الطلب.');
        }
    }

    public function mercerie($locale)
    {

        $categories = MerceryCategory::orderBy('order', 'asc')->get();
                $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);


        $query = Mercery::query()->orderBy('order', 'asc');

        if (request()->has('search')) {
            $search = request()->input('search');
            $query->where('title', 'like', '%' . $search . '%');
        } else if (request()->has('category') && !request()->has('subcategory')) {
            $category = MerceryCategory::where('slug', request()->category)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id');
                $query->whereIn('category_id', $childIds);
            } else {
                $query->where('category_id', null);
            }
        } else if (request()->has('category') && request()->has('subcategory')) {
            $subcategory = MerceryCategory::where('slug', request()->subcategory)->first();
            if ($subcategory) {
                $query->where('category_id', $subcategory->id);
            } else {
                $query->where('category_id', null);
            }
        }

        $merceries = $query->paginate(8);
        

        return view('pages.mercerie', [
            'merceries' => $merceries,
            'categories' => $categories,
                        'home' => $home,

        ]);
    }

    public function mercerieDetail($locale,$slug)
    {
        $mercerie = Mercery::where('slug', $slug)->first();   
            $categories = Category::orderBy('order', 'asc')->get();

        $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);

        if (!$mercerie) {
            abort(404);
        }

        $yl_wilayas = YlWilaya::all();
        $yl_communes = YlCommune::orderBy('name', 'asc')->get();
        $yl_centers = YlCenter::all();
        $yl_fees = YlDeliveryFee::all();

        return view('pages.mercerie-detail', [
            'mercery' => $mercerie,
            'yl_wilayas' => $yl_wilayas,
            'yl_communes' => $yl_communes,
            'yl_centers' => $yl_centers,
            'yl_fees' => $yl_fees,
                    'categories' => $categories,
                                'home' => $home,


        ]);
    }

    public function order_mercery($locale, Request $request, $slug)
    {
        // dd($request->except('_token'));

        try {
            $validatedData = $request->validate([
                'lname' => 'required|string|max:255',
                'fname' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'options_1' => 'string|max:20',
                'options_2' => 'string|max:20',
                'demo_vertical2' => 'string',
                'delivery' => 'required|in:home,center',
                'address' => 'nullable|string|max:255',
                'wilaya_id' => 'required|exists:yl_wilayas,id',
                'center_id' => 'nullable|exists:yl_centers,center_id',
                'commune_id' => 'nullable|exists:yl_communes,id'
            ]);
        } catch (ValidationException $e) {
            dd($e->validator->errors());
            return back()->withErrors($e->validator)->withInput();
        }

        // dd($request->except('_token'),$validatedData);

        $product = Mercery::where('slug', $slug)->first();
        
        $wilaya = YlWilaya::find($validatedData['wilaya_id']);
        $delivery_fees = $wilaya->deliveryFees;

        // dd($delivery_fees);

        if ($validatedData['delivery'] == 'home') {
            $delivery_fee = $delivery_fees->first()->home_fee;
            $adresse = $validatedData['address'];
        } elseif ($validatedData['delivery'] == 'center') {
            $delivery_fee = $delivery_fees->first()->desk_fee;
        }
        
        $quantity = $validatedData['demo_vertical2']; // Assuming quantity is always 1 for mercery orders
        
        $price = $product->price*$quantity;
        $total_price =  $product->price*$quantity + $delivery_fee;
        $priceString = "Prix unitaire : {$product->price} , Quantité : {$quantity} , Livraison: {$delivery_fee} , Total: {$total_price} ";
        
  

        $options = [];
        if (!empty($validatedData['options_1'])) {
            $options[] = $validatedData['options_1'];
        }
        if (!empty($validatedData['options_2'])) {
            $options[] = $validatedData['options_2'];
        }

  
        
        $order = [
            'lname' => $validatedData['lname'],
            'fname' => $validatedData['fname'],
            'phone' => $validatedData['phone'],
            'status' => 'pending', // Added status field
            'product_id' => $product->id, // Added product_id
            'options' => json_encode($options),
            'price' => $priceString, // Added price field
            'total' => $price, // Changed from total_price to total
            'delivery_type' => $validatedData['delivery'],
            'address' => $validatedData['address'],
            'quantity' => $quantity, // Added quantity field
            'yl_wilaya' => (int) $wilaya->id, // Added wilaya name
            'yl_commune' => (int) $validatedData['commune_id'],
            'yl_center' => (int) $validatedData['center_id']
        ];
        
        // dd($order);

        try {
            $order = MerceryOrder::create($order);
            // dd($order);
            // Set a flash message to trigger the modal on page reload
            return redirect()->back()->with('success', 'Votre commande a été soumise avec succès et un agent vous contactera sous peu.<br>تم إرسال طلبك بنجاح وسيقوم أحد الوكلاء بالتواصل معك قريباً.');
        } catch (\Exception $exception) {
            dd($exception);
            Log::channel('errors')->error('Order creation error', ['error' => $exception]);
            return redirect()->back()->with('error', 'Erreur lors de la commande. Veuillez vérifier les champs insérés.<br>حدث خطأ أثناء تقديم الطلب. يرجى التحقق من الحقول المدخلة.');
        }
    }
    
    public function contact($locale)
    {
            $categories = Category::orderBy('order', 'asc')->get();
                    $home = json_decode(file_get_contents(storage_path('app/flat-pages/home.json')), true);


        return view('pages.contact', [
            'categories' => $categories,
                        'home' => $home,

        ]);
    }

    public function send_contact(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'required|string',
            ]);

            $subject = 'Nouveau message depuis Tassamimcom';
            $content = "
                <p>Vous avez reçu un nouveau message depuis Tassamimcom :</p>
                <p><strong>Nom :</strong> {$validatedData['fname']} {$validatedData['lname']}</p>
                <p><strong>Email :</strong> {$validatedData['email']}</p>
                <p><strong>Téléphone :</strong> {$validatedData['phone']}</p>
                <p><strong>Message :</strong></p>
                <p>{$validatedData['message']}</p>
            ";

            // Send email to admin
            Mail::to(config('mail.from.address'))->send(new FrenchMail($subject, $content));

            return redirect()->back()->with('success', 'Votre message a été envoyé avec succès.<br>تم إرسال رسالتك بنجاح.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::channel('errors')->error('Contact form error', ['error' => $e]);
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de l\'envoi du message.<br>حدث خطأ أثناء إرسال الرسالة.');
        }
    }
}
