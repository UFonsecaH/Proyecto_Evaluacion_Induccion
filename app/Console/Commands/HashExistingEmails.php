<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class HashExistingEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:hash-existing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash existing emails in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to hash existing emails...');
        
        $clientes = Cliente::all();
        $hashed = 0;
        $skipped = 0;
        
        foreach ($clientes as $cliente) {
            try {
                $email = $cliente->getRawOriginal('email');
                
                // Check if email is not already hashed (hashes are 64 characters long)
                if (strlen($email) !== 64 || !ctype_xdigit($email)) {
                    // Store original email and hash it
                    DB::table('clientes')
                        ->where('id', $cliente->id)
                        ->update([
                            'email_original' => $email,
                            'email' => hash('sha256', $email)
                        ]);
                    
                    $hashed++;
                    $this->line("Hashed email for client: {$cliente->nombre} -> {$email}");
                } else {
                    $skipped++;
                    $this->line("Skipped client (email already hashed): {$cliente->nombre}");
                }
                
            } catch (\Exception $e) {
                $this->error("Error processing client: {$cliente->nombre} - {$e->getMessage()}");
            }
        }
        
        $this->info("Email hashing completed!");
        $this->info("Hashed: {$hashed} emails");
        $this->info("Skipped: {$skipped} emails (already hashed)");
        
        return Command::SUCCESS;
    }
}
