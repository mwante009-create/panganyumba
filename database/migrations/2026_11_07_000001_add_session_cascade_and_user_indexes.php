$dupPhones = DB::table('users')
    ->select('phone')
    ->whereNotNull('phone')
    ->where('phone', '!=', '')
    ->groupBy('phone')
    ->havingRaw('COUNT(*) > 1')
    ->limit(1)
    ->get()
    ->isNotEmpty();

if ($dupPhones) {
    // Usiongeze unique index kama kuna namba zinazojirudia.
} else {
    Schema::table('users', function (Blueprint $table) {
        $table->unique('phone');
    });
}