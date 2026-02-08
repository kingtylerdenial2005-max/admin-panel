use App\Models\Ride;

public function run(): void
{
    Ride::create([
        'name' => 'Gyrosphere Adventure',
        'type' => 'Thrill',
        'description' => 'Explore the park in a moving Gyrosphere with breathtaking views.',
        'duration' => 30,
        'price' => 50.00,
        'image' => 'rides/gyrosphere.jpg'
    ]);

    Ride::create([
        'name' => 'T-Rex Kingdom',
        'type' => 'Extreme',
        'description' => 'Face the king of dinosaurs in a thrilling encounter.',
        'duration' => 45,
        'price' => 80.00,
        'image' => 'rides/trex.jpg'
    ]);
}
