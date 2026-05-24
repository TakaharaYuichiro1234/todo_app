
import { BASE_PATH } from '../../config.js';
import { getCsrfToken } from '../../utils/common.js';

export async function getAll() {
    const url = `${BASE_PATH}/api/todos`;
    const method = 'GET';

    try {

        const res = await fetch(url, {
            method: method,
        });

        console.log(res);


        if (!res.ok) {
            throw new Error('通信エラー');
        }

        const result = await res.json();
        // console.log(result);
        return result.todos;

    } catch (err) {
        console.error(err);
        return null;
    }
}

export async function store() {
    const title = document.getElementById('title').value;
    const description = document.getElementById('description').value;
    const priority = document.getElementById('priority').value;
    const tags = document.getElementById('tags').value;


    const url = `${BASE_PATH}/api/todos`;
    const method = 'POST';
    const formData = new FormData();
    formData.append('csrf_token', getCsrfToken());
    formData.append('title', title);
    formData.append('description', description);
    formData.append('priority', priority);
    formData.append('tags', tags);
    // formData.append('title', JSON.stringify(temporaryData));

    try {

        const res = await fetch(url, {
            method: method,
            body: formData,
            credentials: 'same-origin', // セッション / CSRF用
        });

        console.log(res);


        if (!res.ok) {
            throw new Error('通信エラー');
        }

        // location.reload();

        // const result = await res.json();
        // console.log(result);

        // // currentStockIdList = stockView.getUsersStockIdList();
        // alert('登録しました');

    } catch (err) {
        console.error(err);
    }
}


export async function delete1(id) {
    const url = `${BASE_PATH}/api/todos/${id}`;
    const method = 'DELETE';
    const formData = new FormData();
    formData.append('csrf_token', getCsrfToken());
    // formData.append('title', title);
    // formData.append('title', JSON.stringify(temporaryData));

    try {

        const res = await fetch(url, {
            method: method,
            body: formData,
            credentials: 'same-origin', // セッション / CSRF用
        });

        console.log(res);


        if (!res.ok) {
            throw new Error('通信エラー');
        }

        location.reload();

        // const result = await res.json();
        // console.log(result);

        // // currentStockIdList = stockView.getUsersStockIdList();
        // alert('登録しました');

    } catch (err) {
        console.error(err);
    }
}


export async function edit(id) {
    // const url = `${BASE_PATH}/api/todos/${id}`;
    // const method = 'DELETE';
    // const formData = new FormData();
    // formData.append('csrf_token', getCsrfToken());
    // // formData.append('title', title);
    // // formData.append('title', JSON.stringify(temporaryData));

    // try {

    //     const res = await fetch(url, {
    //         method: method,
    //         body: formData,
    //         credentials: 'same-origin', // セッション / CSRF用
    //     });

    //     console.log(res);


    //     if (!res.ok) {
    //         throw new Error('通信エラー');
    //     }

    //     location.reload();

    //     // const result = await res.json();
    //     // console.log(result);

    //     // // currentStockIdList = stockView.getUsersStockIdList();
    //     // alert('登録しました');

    // } catch (err) {
    //     console.error(err);
    // }
}


export async function search(keyword) {
    
    const url = `${BASE_PATH}/api/todos/search?keyword=${keyword}`;
    const method = 'GET';

    try {

        const res = await fetch(url, {
            method: method,
        });

        console.log(res);


        if (!res.ok) {
            throw new Error('通信エラー');
        }

        const result = await res.json();
        // console.log(result);
        return result.todos;

    } catch (err) {
        console.error(err);
        return null;
    }
}