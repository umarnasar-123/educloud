<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SQL Query Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="flex">

        <div class="w-64 bg-white p-4 rounded shadow-md h-screen overflow-y-auto mr-6">
            <h2 class="text-lg font-semibold mb-4">Tables</h2>
            <ul id="tableList" class="space-y-2 text-blue-600 cursor-pointer">
            </ul>
        </div>

        <div class="flex-1">
            <div class="p-6 bg-white rounded shadow-md">
                <h1 class="text-xl font-bold mb-4">SQL Query Builder</h1>

                <div class="mb-4">
                    <label for="queryType" class="block text-sm font-medium">Query Type</label>
                    <select id="queryType" class="w-full p-2 border rounded">
                        <option value="select">SELECT</option>
                        <option value="insert">INSERT</option>
                        <option value="update">UPDATE</option>
                        <option value="delete">DELETE</option>
                    </select>
                </div>

                <textarea id="sqlQuery" rows="4" class="w-full p-3 border rounded" placeholder="Enter SQL query..."></textarea>

                <div id="limitWrapper" class="flex items-center gap-4 mt-4 ">
                    <label class="text-sm font-medium">Show Records:</label>
                    <select id="limit-select" class="border px-3 py-2 rounded">
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="300">300</option>
                        <option value="500">500</option>
                        <option value="1000">1000</option>
                        <option value="5000" selected>5000</option>
                    </select>
                </div>

                <div class="flex justify-start gap-4 mt-4">
                    <button id="runQueryBtn" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 flex items-center gap-2">
                        <span class="btn-text">Run Query</span>
                        <span class="loader hidden animate-spin border-2 border-white border-t-transparent rounded-full w-5 h-5"></span>
                    </button>
                </div>

                <div id="resultArea" class="mt-6 overflow-x-auto text-sm"></div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const runQueryBtn = document.getElementById('runQueryBtn');
        const sqlInput = document.getElementById('sqlQuery');
        const resultArea = document.getElementById('resultArea');
        const limitSelect = document.getElementById('limit-select');
        const limitWrapper = document.getElementById('limitWrapper');
        const queryTypeSelect = document.getElementById('queryType');

        function showLoader(show) {
            runQueryBtn.querySelector('.loader').classList.toggle('hidden', !show);
            runQueryBtn.disabled = show;
        }

        queryTypeSelect.addEventListener('change', () => {
            if (queryTypeSelect.value === 'select') {
                limitWrapper.classList.remove('hidden');
            } else {
                limitWrapper.classList.add('hidden');
            }
        });

         document.addEventListener('DOMContentLoaded', () => {
            fetch("{{ route('query-builder-tables') }}")
                .then(response => response.json())
                .then(data => {
                    const tableList = document.getElementById('tableList');
                    tableList.innerHTML = '';

                    if (data.tables.length === 0) {
                        tableList.innerHTML = '<li>No tables found</li>';
                        return;
                    }

                    data.tables.forEach(table => {
                        const li = document.createElement('li');
                        li.textContent = table;
                        li.className = 'hover:underline';
                        li.onclick = () => {
                            sqlInput.value = `SELECT * FROM ${table}`;
                            queryTypeSelect.value = 'select';
                            limitWrapper.classList.remove('hidden');
                        };
                        tableList.appendChild(li);
                    });
                })
                .catch(err => {
                    console.error('Failed to load tables:', err);
                    resultArea.innerHTML = '<p class="text-red-600 mt-4">Failed to fetch tables. Please try again later.</p>';
                });
        });

        runQueryBtn.addEventListener('click', () => {
            const limit = limitSelect.value;
            let sqlQuery = sqlInput.value.trim();
            const queryType = queryTypeSelect.value;

            if (!sqlQuery.toLowerCase().startsWith(queryType)) {
                Swal.fire('Error', `Query should start with ${queryType.toUpperCase()}.`, 'error');
                return;
            }

            if (queryType === 'select' && !/rownum\s*<=/i.test(sqlQuery) && !/limit\s+\d+/i.test(sqlQuery)) {
                sqlQuery = `
                    SELECT * FROM (
                        ${sqlQuery.replace(/;$/, '')}
                    ) WHERE ROWNUM <= ${limit}
                `;
            }

            showLoader(true);

            fetch("{{ route('query-builder-execute') }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({ sql: sqlQuery, type: queryType })
            })
            .then(response => response.json())
            .then(res => {
                showLoader(false);

                if (res.success) {
                    if (queryType === 'select') {
                        if (res.data && res.data.length === 0) {
                            resultArea.innerHTML = '<p class="text-gray-500 mt-4">No records found.</p>';
                            Swal.fire('Success', 'Query executed successfully, but no records found.', 'info');
                        } else {
                            renderTable(res.data);
                            Swal.fire('Success', 'Query executed successfully!', 'success');
                        }
                    } else {
                        resultArea.innerHTML = '<p class="text-green-600 mt-4">Query executed successfully!</p>';
                        Swal.fire('Success', 'Query executed successfully!', 'success');
                    }
                } else {
                    const errorMsg = res.message || 'An unknown error occurred.';
                    resultArea.innerHTML = `<p class="text-red-600 mt-4">Error: ${errorMsg}</p>`;
                    Swal.fire('SQL Error', errorMsg, 'error');
                }
            })
            .catch(err => {
                showLoader(false);
                resultArea.innerHTML = '';
                Swal.fire('Request Failed', err.message || 'Something went wrong. Please try again.', 'error');
                console.error(err);
            });
        });

        function renderTable(data) {
            const headers = Object.keys(data[0]);
            let table = '<table class="min-w-full table-auto border-collapse border border-gray-300 mt-4">';
            table += '<thead><tr class="bg-gray-100">';

            headers.forEach(h => {
                table += `<th class="border p-2">${h}</th>`;
            });
            table += '</tr></thead><tbody>';

            data.forEach(row => {
                table += '<tr>';
                headers.forEach(h => {
                    table += `<td class="border p-2">${row[h]}</td>`;
                });
                table += '</tr>';
            });

            table += '</tbody></table>';
            resultArea.innerHTML = table;
        }
    </script>

</body>
</html>
