import { Puppy, SharedData } from '@/types';
import {Heart, LoaderCircle, X} from "lucide-react";
import { Link, usePage } from '@inertiajs/react';
import { like } from '@/routes/puppies';


export function ShortList( {puppies }: {
    puppies: Puppy[]
}  ){
    const { auth } = usePage<SharedData>().props;
    const firstFivePuppies = puppies.slice(0, 5);
    const extraPuppiesCount = puppies.length - firstFivePuppies.length;
    return (
        <div>
            <h2 className="flex items-center gap-2 font-medium">
                <span>Your shortlist</span>
                <Heart className="fill-pink-500 stroke-pink-500" />
            </h2>
            <ul className="mt-4 flex flex-wrap gap-4">
                {
                    firstFivePuppies
                        .map(puppy => (
                            <List key={puppy.id} puppy={puppy} />
                    ))
                }
                {extraPuppiesCount > 0 && (
                    <i className="text-sm text-slate-800 self-center">+{extraPuppiesCount} more</i>
                )}
            </ul>
        </div>
    )
}

function List( {puppy }: {
    puppy: Puppy;
} ) {
    // const {liked, setLiked} = useLiked();
    return (
        <li className="relative flex items-center overflow-clip rounded-md bg-white shadow-sm ring ring-black/5 transition duration-100 starting:scale-0 starting:opacity-0">
            <img
                height={32}
                width={32}
                alt="Chase"
                className="aspect-square w-8 object-cover"
                src={puppy.imageUrl}
            />
            <p className="px-3 text-sm text-slate-800">{puppy.name}</p>
            <DeleteButton puppy={puppy} />
        </li>
    )
}

function DeleteButton({puppy} : {puppy: Puppy}) {
    return (
        <Link method="PATCH" href={like(puppy.id)} className="group h-full border-l border-slate-100 px-2 hover:bg-slate-100" >
            <LoaderCircle className="hidden size-4 animate-spin stroke-slate-300 group-data-loading:block" />
            <X className="size-4 stroke-slate-400 group-hover:stroke-red-400 group-data-loading:hidden" />
        </Link>
    )
}
