import {Heart, LoaderCircle} from "lucide-react";
import {useState} from "react";
import type { Puppy, SharedData } from '@/types';
import { Link, useForm, usePage } from '@inertiajs/react';
import { clsx } from 'clsx';
import { like } from '@/routes/puppies';

export function LikeToggle({ puppy }:{ puppy: Puppy, }) {
    const { auth } = usePage<SharedData>().props;
    const { processing, patch} = useForm();
    return (
        <form onSubmit={(e) => {
            e.preventDefault();
            patch(like(puppy.id), {
                preserveScroll: true
            });
        }}>
            <button disabled={!auth.user || processing} className={clsx('group', !auth.user && 'cursor-not-allowed')} >
                {processing
                    ? (<LoaderCircle className="animate-spin stroke-slate-300" />)
                    : (<Heart className={clsx(auth.user && puppy.likedBy.includes(auth.user.id)
                            ? "fill-pink-500 stroke-none"
                            : "stroke-slate-200 group-hover:stroke-slate-300")} />)
                }
            </button>
        </form>
    )
}
