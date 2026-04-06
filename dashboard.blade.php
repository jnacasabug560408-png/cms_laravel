<div style="border: 2px solid black; padding: 20px; width: 300px; margin: 20px;">
    <h2>User Information</h2>
    <p><strong>ID:</strong> {{ auth()->user()->id }}</p>
    
    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
    
    <p><strong>Role:</strong> {{ auth()->user()->role }}</p>
    
    <hr>
    <p>Status: Successfully Logged In!</p>
</div>