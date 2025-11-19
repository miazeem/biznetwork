<x-layout>

    <div class="bg-[#304502] w-xl text-white p-6 rounded-lg shadow-lg flex flex-col gap-4">
        <h2 class="text-center text-2xl gap-2">Login</h2>
        <form method="post" action="{{ route('login') }}" class="flex flex-col gap-4">
            @if($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="bg-red-500 text-white p-2 rounded">
                        {{ $error }}
                    </div>
                @endforeach
            @endif
            @csrf

      
                <input type="text"  id="email" name="email" required placeholder="Enter your Email" class="bg-[#F0FED2] text-[#304502] p-2 rounded">
          

          
            
                <input type="password"  id="password" name="password" required placeholder="Enter your Password" class="bg-[#F0FED2] text-[#304502] p-2 rounded">
         
            
            <button type="submit" class="bg-[#54C465] p-2 rounded hover:bg-[#55be64]">Login</button>



        </form>
    </div>

</x-layout>
