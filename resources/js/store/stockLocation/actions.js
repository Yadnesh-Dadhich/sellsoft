import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async stockLocationList(context, payload) {
        try {
            return await axios.get(
                payload.url,
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get stock locations api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async stockLocationDelete(context, payload) {
        try {
            return await axios.delete(
                context.rootGetters.getAppApiUrl + '/stock-location/delete/' + parseInt(payload.id),
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in delete stock location api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getStockLocation(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/stock-location/show/' + parseInt(payload),
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get stock location api call', e);
            })
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getStockLocationDropdown(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/stock-location' + '?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get stock locations api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}