export const AJAX = async (
    url,
    method = "GET",
    body = undefined,
    headers = undefined,
    blob = false,
    formData = false
)=>{

    try {

        const fetchResponse = fetch(`http://localhost:8000/api${url}`, {
                method,
                headers: {
                    'Accept': 'application/json',
                    ...(blob === false && !formData && {
                        'Content-Type': 'application/json; charset=utf-8'
                    }),
                    // 'Cookie': 'PHPSESSID=jnps6kvd7kp5lf0h7j0b6anivg',
                    // 'X-CSRF-TOKEN': `${csrf_token}`,
                    // 'Authorization': `Bearer ${api_token}`,
                    ...headers
                },
                ...(body ? {
                    body: formData ? body : JSON.stringify(body)
                } :
                {})
            })

        const response = await Promise.race([fetchResponse, timeout(60)])
        const data = blob ? await response.blob() : await response.json()

        if(!response.ok) throw new Error(data.message)

        return data

    } catch (error) { throw error }

}

const timeout = function(s)
{
    return new Promise(function(_, reject) {
        setTimeout(() => {
            reject(new Error(`Lo sentimos la consulta tardo ${s} segundos!, vuelve a recargar`));
        }, s * 1000);
    });
};
