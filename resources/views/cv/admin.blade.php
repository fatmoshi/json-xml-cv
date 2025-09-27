@extends('layouts.app')

@section('title', 'Admin CV Dashboard')

@section('content')

    <h2>Admin CV Dashboard</h2>
    <p>Select a person to view their CV in JSON or XML format via API.</p>

    <!-- Dropdown to select user -->
    <label for="user-select" style="font-weight: bold; display: block; margin: 15px 0 8px;">
        Select a Person:
    </label>
    <select id="user-select" style="width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
        <option value="">-- Please select a person --</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
    </select>

    <!-- Action Buttons -->
    <div style="margin: 20px 0;">
        <button onclick="loadJson()" style="padding: 12px 24px; margin: 5px; background-color: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            View CV in JSON
        </button>

        <button onclick="loadXml()" style="padding: 12px 24px; margin: 5px; background-color: #007BFF; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            View CV in XML
        </button>
    </div>

    <!-- Output Area -->
    <div id="output" style="margin-top: 30px; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; background-color: #f9f9f9; display: none;">
        <h4 style="margin-top: 0; color: #333;">📄 CV Output:</h4>
        <pre id="output-content" style="white-space: pre-wrap; word-break: break-word; font-family: 'Courier New', monospace; font-size: 14px; line-height: 1.5; background: #fff; padding: 15px; border-radius: 4px; overflow-x: auto;"></pre>
    </div>

    <!-- JavaScript -->
    <script>
        async function loadJson() {
            const select = document.getElementById('user-select');
            const selectedOption = select.selectedOptions[0];

            if (!selectedOption || !selectedOption.value) {
                alert("⚠️ Please select a person first.");
                return;
            }

            // Extract name only (remove email part in parentheses)
            const fullText = selectedOption.text;
            const name = fullText.split(' (')[0].trim();

            try {
                const url = `/api?name=${encodeURIComponent(name)}&type=json`;
                const response = await fetch(url);

                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({ error: 'Unknown error' }));
                    throw new Error(errorData.error || 'Request failed');
                }

                const data = await response.json();
                document.getElementById('output-content').textContent = JSON.stringify(data, null, 2);
                document.getElementById('output').style.display = 'block';

            } catch (error) {
                document.getElementById('output-content').textContent = `❌ Error: ${error.message}`;
                document.getElementById('output').style.display = 'block';
            }
        }

        async function loadXml() {
            const select = document.getElementById('user-select');
            const selectedOption = select.selectedOptions[0];

            if (!selectedOption || !selectedOption.value) {
                alert("⚠️ Please select a person first.");
                return;
            }

            // Extract name only
            const fullText = selectedOption.text;
            const name = fullText.split(' (')[0].trim();

            try {
                const url = `/api?name=${encodeURIComponent(name)}&type=xml`;
                const response = await fetch(url);

                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`HTTP ${response.status}: ${errorText}`);
                }

                const text = await response.text();
                document.getElementById('output-content').textContent = text;
                document.getElementById('output').style.display = 'block';

            } catch (error) {
                document.getElementById('output-content').textContent = `❌ Error: ${error.message}`;
                document.getElementById('output').style.display = 'block';
            }
        }
    </script>

@endsection