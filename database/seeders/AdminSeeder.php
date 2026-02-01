use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@aspirasi.com'],
            [
                'nisn' => 'admin001',
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'kelas' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'nisn' => '2024001',
                'name' => 'Siswa Contoh',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'kelas' => 'XII IPA 1',
            ]
        );
    }
}
