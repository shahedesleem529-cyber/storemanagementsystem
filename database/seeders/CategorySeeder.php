use App\Models\Category;

public function run()
{
    Category::create([
        'name' => 'Electronics',
        'description' => 'Electronic products'
    ]);

    Category::create([
        'name' => 'Furniture',
        'description' => 'Furniture products'
    ]);
}