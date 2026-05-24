import * as todoApi from './todoApi.js';

export async function showData(todos) {
    const tableBody = document.getElementById('table_body');
    tableBody.innerHTML = '';

    

    for(const todo of todos) {
        const tr = document.createElement('tr');

        const tdTitle = document.createElement('td');
        tdTitle.textContent = todo['title'];

        const tdDescription = document.createElement('td');
        tdDescription.textContent = todo['description'];

        const tdTags = document.createElement('td');
        const meta = JSON.parse(todo['meta']);
        tdTags.textContent = meta['tags'].join(', ');

        const tdRank = document.createElement('td');
        tdRank.textContent = todo['rank'];



        const tdButtons = document.createElement('td');
        tdButtons.classList.add('table_button_container');
        const button1 = document.createElement('button');
        button1.textContent = '編集';
        button1.addEventListener('click', (e) => {
            e.stopPropagation();
            console.log('click edit button ', todo['id']);
            todoApi.edit(todo['id']);
        })
        tdButtons.appendChild(button1);

        const button2 = document.createElement('button');
        button2.textContent = '削除';
        button2.addEventListener('click', (e) => {
            e.stopPropagation();
            if(confirm(`${todo['title']}を削除してもよろしいですか？`)) todoApi.delete1(todo['id']);
        })
        tdButtons.appendChild(button2);

        tr.appendChild(tdTitle);
        tr.appendChild(tdDescription);
        tr.appendChild(tdTags);
        tr.appendChild(tdRank);
        tr.appendChild(tdButtons);
   

        tableBody.appendChild(tr);
    }
}