import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async categoryList(context, payload) {
        try {
            let url = payload.url.length ? payload.url : context.rootGetters.getAppApiUrl + '/category';
            return await axios({
                method: 'GET',
                url: url,
                headers: {
                    'Authorization': 'Bearer ' + cookies.get('access_token')
                }
            }).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get category api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },

    async categoryDelete(context, payload) {
        try {
            return await axios.delete(
                context.rootGetters.getAppApiUrl + '/category/' + parseInt(payload.id),
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in delete category api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getCategory(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/category/' + parseInt(payload),
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get category api call', e);
            })
        } catch (error) {
            console.log('Error', error);
        }
    },

    async getParentCategory(context,catId) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/category/getParentCategory'+'?dropdown=true'+'&catId='+catId,
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return (res);
            }).catch(e => {
                console.log('Error in get parent categories api', e);
            })
        } catch (error) {
            console.log('Error', error)
        }
    },
    async getCategoryList(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/category'+'?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return (res);
            }).catch(e => {
                console.log('Error in get parent categories api', e);
            })
        } catch (error) {
            console.log('Error', error)
        }
    }
}