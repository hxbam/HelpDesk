public function up(): void
{
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id')->nullable();
        $table->string('action'); // ex: 'ticket_created', 'status_changed'
        $table->string('model');  // ex: 'App\Models\Ticket'
        $table->json('old_value')->nullable();
        $table->json('new_value')->nullable();
        $table->string('ip_address', 45)->nullable();
        $table->text('user_agent')->nullable();
        $table->timestamps();
        
        // Empêcher la suppression des logs (RGPD Art. 32)
        $table->softDeletes(); 
    });
}